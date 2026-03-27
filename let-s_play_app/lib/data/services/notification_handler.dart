import 'dart:io';
import 'package:flutter/material.dart';
import 'package:permission_handler/permission_handler.dart';

class NotificationPermissionManager {
  static const String notificationPermissionKey = 'notification_permission_granted';

  /// Check if notification permission is granted
  static Future<bool> isPermissionGranted() async {
    if (Platform.isAndroid) {
      return await Permission.notification.isGranted;
    } else if (Platform.isIOS) {
      return await Permission.notification.isGranted;
    }
    return false;
  }

  /// Request notification permission
  static Future<bool> requestPermission() async {
    try {
      if (Platform.isAndroid) {
        final status = await Permission.notification.request();
        return status.isGranted;
      } else if (Platform.isIOS) {
        final status = await Permission.notification.request();
        return status.isGranted;
      }
      return false;
    } catch (e) {
      debugPrint('❌ Error requesting notification permission: $e');
      return false;
    }
  }

  /// Open app settings to enable notifications
  static Future<void> openSettings() async {
    try {
      await openAppSettings();
    } catch (e) {
      debugPrint('❌ Error opening app settings: $e');
    }
  }

  /// Show permission dialog to user
  static Future<bool> showPermissionDialog(BuildContext context) async {
    bool? result = await showDialog<bool>(
      context: context,
      barrierDismissible: false,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Enable Notifications'),
          content: const Text(
            'Stay connected with your friends and matches! Enable notifications to receive instant messages and updates.',
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.of(context).pop(false),
              child: const Text('Not Now'),
            ),
            TextButton(
              onPressed: () async {
                Navigator.of(context).pop(true);
              },
              child: const Text('Enable'),
            ),
          ],
        );
      },
    );

    if (result == true) {
      return await requestPermission();
    }
    return false;
  }
}

class NotificationHandler {
  /// Handle chat message notifications
  static void handleChatNotification({
    required String senderName,
    required String message,
    required String chatType, // 'friend' or 'match'
    String? chatRoomId,
    String? matchId,
  }) {
    debugPrint('📨 Handling $chatType chat notification from $senderName');
    
    // You can customize notification handling here
    // For example, update unread count, show in-app notification, etc.
  }

  /// Handle match notifications
  static void handleMatchNotification({
    required String title,
    required String body,
    required String matchId,
    String? notificationType, // 'match_created', 'match_updated', 'match_cancelled'
  }) {
    debugPrint('⚽ Handling match notification: $title');
    
    // Handle match-specific notifications
    switch (notificationType) {
      case 'match_created':
        _handleMatchCreated(matchId);
        break;
      case 'match_updated':
        _handleMatchUpdated(matchId);
        break;
      case 'match_cancelled':
        _handleMatchCancelled(matchId);
        break;
      default:
        _handleGenericMatchNotification(matchId);
    }
  }

  /// Handle booking notifications
  static void handleBookingNotification({
    required String title,
    required String body,
    required String bookingId,
    String? notificationType, // 'booking_confirmed', 'booking_reminder', 'booking_cancelled'
  }) {
    debugPrint('📅 Handling booking notification: $title');
    
    // Handle booking-specific notifications
    switch (notificationType) {
      case 'booking_confirmed':
        _handleBookingConfirmed(bookingId);
        break;
      case 'booking_reminder':
        _handleBookingReminder(bookingId);
        break;
      case 'booking_cancelled':
        _handleBookingCancelled(bookingId);
        break;
      default:
        _handleGenericBookingNotification(bookingId);
    }
  }

  /// Handle friend request notifications
  static void handleFriendNotification({
    required String title,
    required String body,
    required String senderId,
    String? notificationType, // 'friend_request', 'friend_accepted'
  }) {
    debugPrint('👥 Handling friend notification: $title');
    
    // Handle friend-specific notifications
    switch (notificationType) {
      case 'friend_request':
        _handleFriendRequest(senderId);
        break;
      case 'friend_accepted':
        _handleFriendAccepted(senderId);
        break;
      default:
        _handleGenericFriendNotification(senderId);
    }
  }

  // Private handlers for specific notification types
  static void _handleMatchCreated(String matchId) {
    debugPrint('✅ New match created: $matchId');
    // Navigate to match details or update match list
  }

  static void _handleMatchUpdated(String matchId) {
    debugPrint('🔄 Match updated: $matchId');
    // Refresh match data
  }

  static void _handleMatchCancelled(String matchId) {
    debugPrint('❌ Match cancelled: $matchId');
    // Remove from match list or show cancellation notice
  }

  static void _handleGenericMatchNotification(String matchId) {
    debugPrint('📋 Generic match notification: $matchId');
  }

  static void _handleBookingConfirmed(String bookingId) {
    debugPrint('✅ Booking confirmed: $bookingId');
    // Update booking status
  }

  static void _handleBookingReminder(String bookingId) {
    debugPrint('⏰ Booking reminder: $bookingId');
    // Show reminder dialog or update UI
  }

  static void _handleBookingCancelled(String bookingId) {
    debugPrint('❌ Booking cancelled: $bookingId');
    // Update booking status
  }

  static void _handleGenericBookingNotification(String bookingId) {
    debugPrint('📋 Generic booking notification: $bookingId');
  }

  static void _handleFriendRequest(String senderId) {
    debugPrint('🤝 Friend request from: $senderId');
    // Update friend requests list
  }

  static void _handleFriendAccepted(String senderId) {
    debugPrint('✅ Friend request accepted: $senderId');
    // Update friends list
  }

  static void _handleGenericFriendNotification(String senderId) {
    debugPrint('📋 Generic friend notification: $senderId');
  }

  /// Parse notification payload and route to appropriate handler
  static void parseAndHandleNotification(Map<String, dynamic> data) {
    final type = data['type'] as String?;
    final title = data['title'] as String?;
    final body = data['body'] as String?;

    if (type == null || title == null || body == null) {
      debugPrint('❌ Invalid notification payload');
      return;
    }

    switch (type) {
      case 'chat':
        handleChatNotification(
          senderName: data['sender_name'] ?? 'Unknown',
          message: body,
          chatType: data['chat_type'] ?? 'friend',
          chatRoomId: data['chat_room_id'],
          matchId: data['match_id'],
        );
        break;
      case 'match':
        handleMatchNotification(
          title: title,
          body: body,
          matchId: data['match_id'] ?? '',
          notificationType: data['notification_type'],
        );
        break;
      case 'booking':
        handleBookingNotification(
          title: title,
          body: body,
          bookingId: data['booking_id'] ?? '',
          notificationType: data['notification_type'],
        );
        break;
      case 'friend':
        handleFriendNotification(
          title: title,
          body: body,
          senderId: data['sender_id'] ?? '',
          notificationType: data['notification_type'],
        );
        break;
      default:
        debugPrint('❌ Unknown notification type: $type');
    }
  }
}
