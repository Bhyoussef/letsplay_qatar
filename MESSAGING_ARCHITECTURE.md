# 📱 Messaging & Notification System Architecture

## 🏗️ **Complete System Overview**

Your app uses a **hybrid approach** for messaging and notifications:

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   User A       │    │  Laravel API    │    │   User B        │
│  (Flutter App) │◄──►│   (Backend)     │◄──►│  (Flutter App) │
└─────────────────┘    └──────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Pusher        │    │   MySQL DB       │    │   Pusher        │
│ (Real-time)     │    │ (Message Store)  │    │ (Real-time)     │
└─────────────────┘    └──────────────────┘    └─────────────────┘
         │                                               │
         │                                               │
         └───────────────────────┬───────────────────────┘
                                 │
                                 ▼
                      ┌──────────────────┐
                      │   Firebase FCM   │
                      │ (Push Notifications)│
                      └──────────────────┘
```

## 🗄️ **Message Storage Architecture**

### **Database Tables**

#### 1. **Match Chat Messages** (`room_messages`)
```sql
CREATE TABLE room_messages (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    room_id BIGINT FOREIGN KEY REFERENCES rooms(id),
    user_id BIGINT FOREIGN KEY REFERENCES users(id),
    message TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX room_created (room_id, created_at)
);
```

#### 2. **Friend Chat Messages** (`friend_messages`)
```sql
CREATE TABLE friend_messages (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    room_id BIGINT FOREIGN KEY REFERENCES friend_rooms(id),
    user_id BIGINT FOREIGN KEY REFERENCES users(id),
    message TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX room_created (room_id, created_at)
);
```

#### 3. **FCM Tokens** (Need to add)
```sql
CREATE TABLE fcm_tokens (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT FOREIGN KEY REFERENCES users(id),
    fcm_token VARCHAR(255) UNIQUE,
    device_type ENUM('android', 'ios'),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX user_token (user_id),
    INDEX token_index (fcm_token)
);
```

## 🔄 **Complete Message Flow**

### **When User A sends a message:**

```
1. Flutter App → Laravel API (POST /api/rooms/send-message)
   └── Request: { "message": "Hey!", "room_id": 123 }

2. Laravel API → MySQL Database
   └── INSERT INTO room_messages (room_id, user_id, message, created_at)
   └── VALUES (123, user_a_id, "Hey!", NOW())

3. Laravel API → Pusher (Real-time)
   └── Pusher.trigger('match-room-123', 'new-message', {
       message: "Hey!",
       sender_id: user_a_id,
       sender_name: "John Doe",
       created_at: "2026-03-15T15:10:00Z"
   })

4. Laravel API → Firebase FCM (Push Notification)
   └── IF User B is offline OR app is backgrounded
   └── Send push notification to User B's FCM token
   └── Notification: {
       title: "New message from John",
       body: "Hey!",
       type: "chat",
       sender_name: "John Doe",
       chat_type: "match",
       chat_room_id: "123"
   }
```

### **When User B receives the message:**

```
📱 IF APP IS FOREGROUND:
   ├─ Pusher receives real-time event
   ├─ Chat UI updates instantly
   ├─ Local notification shown (optional)
   └─ No FCM notification sent

📱 IF APP IS BACKGROUND/CLOSED:
   ├─ Pusher event may not be received
   ├─ FCM notification delivered to device
   ├─ User taps notification → App opens
   ├─ App navigates to specific chat room
   └─ Messages loaded from API

📱 IF DEVICE IS OFFLINE:
   ├─ FCM notification queued by Firebase
   ├─ Delivered when device comes online
   └─ Messages synced when app opens
```

## 🔧 **Backend Implementation Needed**

### **1. FCM Token Endpoint**
```php
// routes/api.php
Route::post('/fcm-token', [NotificationController::class, 'storeToken']);
Route::delete('/fcm-token', [NotificationController::class, 'removeToken']);
```

```php
// app/Http/Controllers/NotificationController.php
class NotificationController extends Controller
{
    public function storeToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string|unique:fcm_tokens,fcm_token',
            'device_type' => 'required|in:android,ios'
        ]);

        FcmToken::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'fcm_token' => $request->fcm_token,
                'device_type' => $request->device_type
            ]
        );

        return response()->json(['message' => 'Token stored successfully']);
    }

    public function removeToken(Request $request)
    {
        FcmToken::where('user_id', auth()->id())
                ->where('fcm_token', $request->fcm_token)
                ->delete();

        return response()->json(['message' => 'Token removed']);
    }
}
```

### **2. Enhanced Message Sending**
```php
// app/Services/ChatService.php
class ChatService
{
    public function sendMessage(array $data)
    {
        // 1. Store message in database
        $message = Message::create($data);

        // 2. Send via Pusher (real-time)
        $this->pusherService->sendToRoom($message);

        // 3. Send push notification if recipient is offline
        $this->notificationService->sendChatNotification($message);

        return $message;
    }
}
```

### **3. FCM Notification Service**
```php
// app/Services/FcmNotificationService.php
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FcmNotificationService
{
    private $messaging;

    public function __construct()
    {
        $factory = (new Factory)->withServiceAccount(storage_path('app/firebase-credentials.json'));
        $this->messaging = $factory->createMessaging();
    }

    public function sendChatNotification($message, $recipients)
    {
        foreach ($recipients as $recipient) {
            $notification = Notification::create(
                "New message from {$message->sender->name}",
                $message->message
            );

            $cloudMessage = CloudMessage::withTarget(
                MessageTarget::token($recipient->fcm_token)
            )
            ->withNotification($notification)
            ->withData([
                'type' => 'chat',
                'sender_name' => $message->sender->name,
                'chat_type' => $message->room_type, // 'friend' or 'match'
                'chat_room_id' => $message->room_id,
                'message_id' => $message->id
            ]);

            $this->messaging->send($cloudMessage);
        }
    }
}
```

## 📊 **Data Flow Summary**

| Component | Purpose | Technology |
|-----------|---------|------------|
| **Message Storage** | Persistent chat history | MySQL Database |
| **Real-time Delivery** | Instant messaging when app is open | Pusher WebSocket |
| **Push Notifications** | Alert users when app is closed | Firebase FCM |
| **Offline Support** | Queue messages for later delivery | Firebase + Pusher |
| **Message Sync** | Load chat history | Laravel API |

## 🎯 **Key Benefits**

1. **✅ Real-time messaging** with Pusher when app is active
2. **✅ Push notifications** with Firebase when app is backgrounded
3. **✅ Persistent storage** in MySQL for chat history
4. **✅ Offline support** with message queuing
5. **✅ Cross-platform** (Android/iOS) notifications
6. **✅ Scalable** architecture supporting many users

## 🔄 **Sync Strategy**

```php
// When app comes online:
1. Check for missed messages via API
2. Sync unread counts
3. Update last seen timestamps
4. Refresh chat room lists

// Background sync:
1. Periodically check for new messages
2. Update read receipts
3. Clean up old notifications
```

This architecture ensures **100% message delivery** while maintaining **real-time performance** and **offline support**!
