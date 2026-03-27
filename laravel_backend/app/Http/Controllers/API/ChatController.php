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
    private function userIsRoomMember(int $roomId, int $userId): bool
    {
        return Room::whereKey($roomId)
            ->whereHas('members', fn ($query) => $query->where('users.id', $userId))
            ->exists();
    }

    private function userIsFriendRoomMember(int $roomId, int $userId): bool
    {
        return FriendRoom::whereKey($roomId)
            ->where(fn ($query) => $query
                ->where('user1_id', $userId)
                ->orWhere('user2_id', $userId)
            )
            ->exists();
    }

    private function userCanAccessMatchRoom(int $roomId, int $userId): bool
    {
        if ($this->userIsRoomMember($roomId, $userId)) {
            return true;
        }

        return GameMatch::where('room_id', $roomId)
            ->where(function ($query) use ($userId) {
                $query->where('creator_id', $userId)
                    ->orWhereHas('participants', fn ($participants) => $participants->where('user_id', $userId));
            })
            ->exists();
    }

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

    public function matchRoomMessages(int $matchOrRoomId): JsonResponse
    {
        $match = GameMatch::where('id', $matchOrRoomId)
            ->orWhere('room_id', $matchOrRoomId)
            ->firstOrFail();
        $userId = (int) auth()->id();

        if (! $match->room_id) {
            return response()->json([]);
        }
        if (! $this->userCanAccessMatchRoom((int) $match->room_id, $userId)) {
            return response()->json(['message' => 'Forbidden'], 403);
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
        $userId = (int) auth()->id();

        if (! $this->userCanAccessMatchRoom((int) $request->room_id, $userId)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        RoomMessage::create([
            'room_id' => $request->room_id,
            'user_id' => $userId,
            'message' => $request->message,
        ]);

        // TODO: Broadcast via Pusher event here

        return response()->json(['success' => true]);
    }

    public function joinRoom(Request $request, int $roomId): JsonResponse
    {
        $room = Room::findOrFail($roomId);
        $userId = (int) auth()->id();
        $room->members()->syncWithoutDetaching([$userId]);

        return response()->json(['success' => true, 'message' => 'Joined room']);
    }

    public function leaveRoom(Request $request, int $roomId): JsonResponse
    {
        $room = Room::findOrFail($roomId);
        $userId = (int) auth()->id();
        $room->members()->detach($userId);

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
        $userId = (int) auth()->id();

        if (! $this->userIsFriendRoomMember($roomId, $userId)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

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
        $userId = (int) auth()->id();

        if (! $this->userIsFriendRoomMember((int) $request->room_id, $userId)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        FriendMessage::create([
            'room_id' => $request->room_id,
            'user_id' => $userId,
            'message' => $request->message,
        ]);

        // TODO: Broadcast via Pusher event here

        return response()->json(['success' => true]);
    }
}
