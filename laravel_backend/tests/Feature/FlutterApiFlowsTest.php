<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\CategoryDuration;
use App\Models\CategoryPlayerCount;
use App\Models\FriendMessage;
use App\Models\FriendRoom;
use App\Models\GameMatch;
use App\Models\MatchParticipant;
use App\Models\Otp;
use App\Models\PaymentCard;
use App\Models\Playground;
use App\Models\Room;
use App\Models\RoomMessage;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FlutterApiFlowsTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(array $overrides = []): User
    {
        static $i = 1000;
        $i++;

        return User::create(array_merge([
            'first_name' => 'Flow',
            'last_name' => "User{$i}",
            'phone' => "+97477{$i}",
            'email' => "flow{$i}@example.com",
            'password' => Hash::make('password123'),
            'gender' => 'male',
            'phone_verified_at' => now(),
        ], $overrides));
    }

    private function bootstrapCoreData(): array
    {
        $merchant = $this->makeUser(['email' => 'merchant-flow@example.com', 'phone' => '+97470000001']);
        $user = $this->makeUser(['email' => 'app-user@example.com', 'phone' => '+97470000002']);
        $friend = $this->makeUser(['email' => 'friend-user@example.com', 'phone' => '+97470000003']);

        $category = Category::create([
            'en_name' => 'Football',
            'ar_name' => 'كرة القدم',
            'status' => 1,
        ]);
        $duration = CategoryDuration::create(['category_id' => $category->id, 'duration' => 60]);
        $playerCount = CategoryPlayerCount::create(['category_id' => $category->id, 'players_count' => 5]);

        $playground = Playground::create([
            'merchant_id' => $merchant->id,
            'en_name' => 'Flow Playground',
            'ar_name' => 'ملعب فلو',
            'full_address' => 'Doha',
            'latitude' => 25.2854,
            'longitude' => 51.5310,
            'price' => 200,
            'status' => 'active',
        ]);
        $playground->categories()->attach([$category->id]);

        $room = Room::create();
        $match = GameMatch::create([
            'playground_id' => $playground->id,
            'category_id' => $category->id,
            'category_duration_id' => $duration->id,
            'category_number_player_id' => $playerCount->id,
            'creator_id' => $user->id,
            'room_id' => $room->id,
            'type' => 'public',
            'start_at' => now()->addDays(2),
            'end_at' => now()->addDays(2)->addHour(),
            'price' => 200,
            'status' => 'pending',
        ]);
        $teamA = Team::create(['match_id' => $match->id, 'name' => 'Team A']);
        $teamB = Team::create(['match_id' => $match->id, 'name' => 'Team B']);

        MatchParticipant::create([
            'match_id' => $match->id,
            'team_id' => $teamA->id,
            'user_id' => $user->id,
            'position' => 0,
            'confirmed' => true,
        ]);
        MatchParticipant::create([
            'match_id' => $match->id,
            'team_id' => $teamB->id,
            'user_id' => $friend->id,
            'position' => 1,
            'confirmed' => true,
        ]);

        $room->members()->attach([$user->id, $friend->id]);
        RoomMessage::create(['room_id' => $room->id, 'user_id' => $user->id, 'message' => 'hello room']);

        $friendRoom = FriendRoom::create(['user1_id' => $user->id, 'user2_id' => $friend->id]);
        FriendMessage::create(['room_id' => $friendRoom->id, 'user_id' => $friend->id, 'message' => 'hello friend']);

        $booking = Booking::create([
            'user_id' => $user->id,
            'match_id' => $match->id,
            'amount' => 100,
            'status' => 'paid',
            'expiration_time' => now()->addDays(1),
        ]);

        PaymentCard::create([
            'user_id' => $user->id,
            'card_token' => 'tok_123',
            'card_bin' => '411111',
            'card_last4' => '1111',
            'card_holder' => 'Flow User',
            'card_scheme' => 'visa',
        ]);

        return compact(
            'merchant',
            'user',
            'friend',
            'category',
            'duration',
            'playerCount',
            'playground',
            'room',
            'match',
            'teamA',
            'teamB',
            'friendRoom',
            'booking'
        );
    }

    public function test_public_auth_endpoints_used_by_flutter_work(): void
    {
        $loginUser = $this->makeUser(['phone' => '+97479990000', 'password' => Hash::make('password123')]);
        Otp::create([
            'phone' => '+97479990001',
            'otp' => '123456',
            'type' => 'register',
            'expires_at' => now()->addMinutes(10),
            'used' => false,
        ]);
        Otp::create([
            'phone' => $loginUser->phone,
            'otp' => '111111',
            'type' => 'forgot_password',
            'expires_at' => now()->addMinutes(10),
            'used' => false,
        ]);

        $this->postJson('/api/sendotp', ['phone' => '+97479990099', 'type' => 'register'])->assertOk();

        $this->postJson('/api/signin', ['phone' => $loginUser->phone, 'password' => 'password123'])
            ->assertOk()
            ->assertJsonStructure(['success', 'token', 'user']);

        $this->postJson('/api/signup', [
            'first_name' => 'New',
            'last_name' => 'User',
            'phone' => '+97479990001',
            'otp' => '123456',
            'email' => 'new-user@example.com',
            'password' => 'password123',
            'gender' => 'male',
        ])->assertCreated();

        $this->postJson('/api/forgot-password', [
            'phone' => $loginUser->phone,
            'otp' => '111111',
            'new_password' => 'newpassword123',
            'new_confirm_password' => 'newpassword123',
        ])->assertOk();
    }

    public function test_authenticated_flutter_api_flows_smoke_test(): void
    {
        $fx = $this->bootstrapCoreData();
        $user = $fx['user'];
        $token = $user->createToken('test')->plainTextToken;
        $headers = ['Authorization' => "Bearer {$token}"];

        // Auth + profile
        $this->getJson('/api/verifyToken', $headers)->assertOk();
        $this->getJson('/api/user', $headers)->assertOk();
        $this->postJson('/api/user/info/update', ['first_name' => 'Updated'], $headers)->assertOk();
        $this->postJson('/api/user/password/update', [
            'current_password' => 'password123',
            'new_password' => 'password456',
        ], $headers)->assertOk();
        $this->putJson('/api/user/favorite_categories/update', [
            'favorites' => [$fx['category']->id],
        ], $headers)->assertOk();
        $this->getJson('/api/user/favorite_categories', $headers)->assertOk();
        $this->getJson('/api/user/counts', $headers)->assertOk();
        $this->getJson('/api/user/sports', $headers)->assertOk();
        $this->getJson('/api/user/clubs', $headers)->assertOk();
        $this->getJson('/api/user/frequent_players', $headers)->assertOk();

        // Avatar upload flow
        $this->postJson('/api/user/picture/update', [], $headers)->assertStatus(422);
        $this->post('/api/user/picture/update', [
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ], $headers)->assertOk();

        // categories / playgrounds
        $this->getJson('/api/categories', $headers)->assertOk();
        $this->postJson('/api/playgrounds/category', [
            'category_id' => $fx['category']->id,
            'type' => 'public',
            'latitude' => 25.2854,
            'longitude' => 51.5310,
        ], $headers)->assertOk();
        $this->postJson("/api/playgrounds/details/{$fx['playground']->id}", [
            'type' => 'public',
            'latitude' => 25.2854,
            'longitude' => 51.5310,
        ], $headers)->assertOk();
        $this->putJson("/api/playgrounds/favorite/{$fx['playground']->id}", ['favorite' => true], $headers)->assertOk();
        $this->getJson('/api/playgrounds/favorite', $headers)->assertOk();
        $this->postJson('/api/playgrounds/available', [
            'start_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'duration_id' => $fx['duration']->id,
            'playground_id' => $fx['playground']->id,
        ], $headers)->assertOk();

        // home + search
        $this->postJson('/api/home', ['latitude' => 25.2854, 'longitude' => 51.5310], $headers)->assertOk();
        $this->postJson('/api/home/search', [
            'search' => 'Flow',
            'type' => 'playground',
            'categories' => [$fx['category']->id],
            'latitude' => 25.2854,
            'longitude' => 51.5310,
        ], $headers)->assertOk();

        // matches
        $this->getJson("/api/matches/details/{$fx['match']->id}", $headers)->assertOk();
        $this->postJson('/api/matches/public?page=1', [
            'latitude' => 25.2854,
            'longitude' => 51.5310,
        ], $headers)->assertOk();
        $this->getJson("/api/matches/create/settings/{$fx['category']->id}", $headers)->assertOk();
        $this->postJson('/api/matches/available-playground', [
            'playground_id' => $fx['playground']->id,
            'duration_id' => $fx['duration']->id,
            'start_at' => now()->addDays(4)->format('Y-m-d H:i:s'),
        ], $headers)->assertOk();
        $create = $this->postJson('/api/matches/create', [
            'playground_id' => $fx['playground']->id,
            'type' => 'public',
            'start_date' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'duration_id' => $fx['duration']->id,
            'number_players_id' => $fx['playerCount']->id,
            'price' => 180,
        ], $headers)->assertCreated();
        $newMatchId = $create->json('matchId');

        $newTeamId = Team::where('match_id', $newMatchId)->where('name', 'Team B')->value('id');
        $this->postJson('/api/matches/join', [
            'match_id' => $newMatchId,
            'team_id' => $newTeamId,
            'position' => 2,
        ], $headers)->assertStatus(422);

        $this->postJson('/api/matches/invitation', [
            'match_id' => $newMatchId,
            'team_id' => $newTeamId,
            'user_id' => $fx['friend']->id,
            'position' => 3,
        ], $headers)->assertStatus(201);
        $this->postJson("/api/matches/invitation/cancel/{$newMatchId}", [], $headers)->assertStatus(201);
        $this->postJson("/api/matches/participant/cancel/{$newMatchId}", ['player' => $user->id], $headers)->assertStatus(201);
        $this->getJson('/api/matches/score', $headers)->assertOk();
        $this->postJson('/api/matches/add-score', [
            'match_id' => $fx['match']->id,
            'sets' => [['set_number' => 1, 'team_a_score' => 6, 'team_b_score' => 4]],
        ], $headers)->assertStatus(201);
        $this->getJson('/api/matches/players?search=Flow', $headers)->assertOk();

        // booking
        $this->getJson('/api/booking/upcoming', $headers)->assertOk();
        $this->getJson('/api/booking/history', $headers)->assertOk();

        // chat
        $this->getJson('/api/rooms', $headers)->assertOk();
        $this->getJson("/api/rooms/{$fx['room']->id}", $headers)->assertOk();
        $this->postJson('/api/rooms/send-message', [
            'message' => 'message from test',
            'room_id' => $fx['room']->id,
        ], $headers)->assertOk();
        $this->postJson("/api/rooms/join/{$fx['room']->id}", [], $headers)->assertOk();
        $this->postJson("/api/rooms/leave/{$fx['room']->id}", [], $headers)->assertOk();
        $this->getJson('/api/friend_messages', $headers)->assertOk();
        $this->getJson("/api/friend_messages/latest/{$fx['friendRoom']->id}", $headers)->assertOk();
        $this->postJson('/api/friend_messages/send', [
            'message' => 'friend test',
            'room_id' => $fx['friendRoom']->id,
        ], $headers)->assertOk();

        // payment + cards
        $this->postJson('/api/dibsy/pay', ['amount' => 10, 'booking_id' => $fx['booking']->id], $headers)->assertOk();
        $this->getJson('/api/dibsy/customer/card', $headers)->assertOk();
        $this->postJson('/api/dibsy/customer/card/delete', ['card_token' => 'tok_123'], $headers)->assertOk();

        // fcm token flow
        $this->postJson('/api/fcm-token', ['fcm_token' => 'fcm_abc_123'], $headers)->assertOk();
        $this->deleteJson('/api/fcm-token', ['fcm_token' => 'fcm_abc_123'], $headers)->assertOk();

        // logout
        $this->postJson('/api/logout', [], $headers)->assertOk();
    }
}
