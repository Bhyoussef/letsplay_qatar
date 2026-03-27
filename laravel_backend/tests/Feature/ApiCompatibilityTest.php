<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CategoryDuration;
use App\Models\CategoryPlayerCount;
use App\Models\GameMatch;
use App\Models\Playground;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        static $i = 1;
        $i++;

        return User::create(array_merge([
            'first_name' => 'Test',
            'last_name' => "User{$i}",
            'phone' => "+9745555{$i}",
            'email' => "user{$i}@example.com",
            'password' => bcrypt('password'),
            'gender' => 'male',
            'phone_verified_at' => now(),
        ], $overrides));
    }

    private function createPlaygroundFor(User $merchant): Playground
    {
        return Playground::create([
            'merchant_id' => $merchant->id,
            'en_name' => 'Test Playground',
            'ar_name' => 'ملعب تجريبي',
            'full_address' => 'Doha',
            'latitude' => 25.2854,
            'longitude' => 51.5310,
            'price' => 120,
            'status' => 'active',
        ]);
    }

    public function test_create_match_settings_endpoint_matches_flutter_shape(): void
    {
        $user = $this->createUser();
        $category = Category::create([
            'en_name' => 'Football',
            'ar_name' => 'كرة القدم',
            'status' => 1,
        ]);
        CategoryDuration::create(['category_id' => $category->id, 'duration' => 60]);
        CategoryPlayerCount::create(['category_id' => $category->id, 'players_count' => 11]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson("/api/matches/create/settings/{$category->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'id',
                'ar_name',
                'en_name',
                'number_players' => [['id', 'category_id', 'players_count']],
                'durations' => [['id', 'category_id', 'duration']],
            ]);
    }

    public function test_available_playground_endpoint_returns_false_for_overlapping_match(): void
    {
        $user = $this->createUser();
        $merchant = $this->createUser(['email' => 'merchant1@example.com', 'phone' => '+97466660001']);
        $category = Category::create(['en_name' => 'Padel', 'ar_name' => 'بادل', 'status' => 1]);
        $duration = CategoryDuration::create(['category_id' => $category->id, 'duration' => 60]);
        $playerCount = CategoryPlayerCount::create(['category_id' => $category->id, 'players_count' => 4]);
        $playground = $this->createPlaygroundFor($merchant);

        GameMatch::create([
            'playground_id' => $playground->id,
            'category_id' => $category->id,
            'category_duration_id' => $duration->id,
            'category_number_player_id' => $playerCount->id,
            'creator_id' => $user->id,
            'type' => 'public',
            'start_at' => '2030-01-01 10:00:00',
            'end_at' => '2030-01-01 11:00:00',
            'price' => 100,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/matches/available-playground', [
            'playground_id' => $playground->id,
            'duration_id' => $duration->id,
            'start_at' => '2030-01-01 10:30:00',
        ]);

        $response->assertOk()->assertJson(['playground' => false]);
    }

    public function test_create_match_accepts_flutter_payload_aliases_and_returns_match_id_and_to_be_paid(): void
    {
        $user = $this->createUser();
        $merchant = $this->createUser(['email' => 'merchant2@example.com', 'phone' => '+97466660002']);
        $category = Category::create(['en_name' => 'Basketball', 'ar_name' => 'كرة السلة', 'status' => 1]);
        $duration = CategoryDuration::create(['category_id' => $category->id, 'duration' => 90]);
        $playerCount = CategoryPlayerCount::create(['category_id' => $category->id, 'players_count' => 5]);
        $playground = $this->createPlaygroundFor($merchant);

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/matches/create', [
            'playground_id' => $playground->id,
            'type' => 'public',
            'start_date' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'duration_id' => $duration->id,
            'number_players_id' => $playerCount->id,
            'price' => 150,
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['success', 'match', 'matchId', 'toBePaid']);
    }
}
