<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\FriendMessage;
use App\Models\FriendRoom;
use App\Models\GameMatch;
use App\Models\Room;
use App\Models\RoomMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // ─── Match Chat Rooms ─────────────────────────────────────────────

    public function matchRooms(Request $request): JsonResponse
    {
        $rooms = GameMatch::whereHas('room.members', fn ($q) =>
                $q->where('users.id', auth()->id())
            )
            ->with(['playground', 'category', 'teams.participants.user', 'room'])
            ->get();

        return response()->json($rooms);
    }

    public function matchRoomMessages(int $matchId): JsonResponse
    {
        $match = GameMatch::findOrFail($matchId);

        if (! $match->room_id) {
            return response()->json([]);
        }

        $messages = RoomMessage::where('room_id', $match->room_id)
            ->with('sender')
            ->orderBy('created_at')
            ->get()
            ->map(fn ($msg) => [
                'id'        => (string) $msg->id,
                'author'    => ['id' => (string) $msg->user_id],
                'text'      => $msg->message,
                'createdAt' => $msg->created_at->timestamp * 1000,
                'type'      => 'text',
            ]);

        return response()->json($messages);
    }

    public function sendMatchMessage(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'room_id' => 'required|exists:rooms,id',
        ]);

        RoomMessage::create([
            'room_id' => $request->room_id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        // TODO: Broadcast via Pusher event here

        return response()->json(['success' => true]);
    }

    public function joinRoom(Request $request, int $roomId): JsonResponse
    {
        $room = Room::findOrFail($roomId);
        $room->members()->syncWithoutDetaching([auth()->id()]);

        return response()->json(['success' => true, 'message' => 'Joined room']);
    }

    public function leaveRoom(Request $request, int $roomId): JsonResponse
    {
        $room = Room::findOrFail($roomId);
        $room->members()->detach(auth()->id());

        return response()->json(['success' => true, 'message' => 'Left room']);
    }

    // ─── Friend Chat ──────────────────────────────────────────────────

    public function friendRooms(Request $request): JsonResponse
    {
        $userId = auth()->id();

        $rooms = FriendRoom::where('user1_id', $userId)
            ->orWhere('user2_id', $userId)
            ->with(['user1', 'user2'])
            ->get()
            ->map(function (FriendRoom $room) use ($userId) {
                $friend = $room->user1_id === $userId ? $room->user2 : $room->user1;
                $friend->room_id = $room->id;
                return $friend;
            });

        return response()->json($rooms);
    }

    public function friendRoomMessages(int $roomId): JsonResponse
    {
        $messages = FriendMessage::where('room_id', $roomId)
            ->with('sender')
            ->orderBy('created_at')
            ->get()
            ->map(fn ($msg) => [
                'id'        => (string) $msg->id,
                'author'    => ['id' => (string) $msg->user_id],
                'text'      => $msg->message,
                'createdAt' => $msg->created_at->timestamp * 1000,
                'type'      => 'text',
            ]);

        return response()->json($messages);
    }

    public function sendFriendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'room_id' => 'required|exists:friend_rooms,id',
        ]);

        FriendMessage::create([
            'room_id' => $request->room_id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        // TODO: Broadcast via Pusher event here

        return response()->json(['success' => true]);
    }
}
