<?php

namespace Database\Seeders;

use App\Models\GameMatch;
use App\Models\MatchParticipant;
use App\Models\MatchInvitation;
use App\Models\Team;
use App\Models\User;
use App\Models\Playground;
use App\Models\Category;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $playgrounds = Playground::all();
        $categories = Category::all();
        $rooms = Room::all();

        if ($users->count() < 2 || $playgrounds->count() < 1 || $categories->count() < 1) {
            $this->command->warn('Need at least 2 users, 1 playground, and 1 category to create matches');
            return;
        }

        $matches = [
            [
                'playground_id' => $playgrounds->where('en_name', 'Al Duhail Sports Complex')->first()->id,
                'category_id' => $categories->where('en_name', 'Football')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Football')->first()->id, // Using category as duration fallback
                'category_number_player_id' => 1, // 11 players (standard football)
                'creator_id' => $users->where('phone', '+97455512345')->first()->id,
                'room_id' => 1, // First created room
                'type' => 'public',
                'start_at' => Carbon::tomorrow()->setTime(18, 0), // Tomorrow 6 PM
                'end_at' => Carbon::tomorrow()->setTime(19, 30), // Tomorrow 7:30 PM
                'price' => 15.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'Aspire Zone Sports Hall')->first()->id,
                'category_id' => $categories->where('en_name', 'Basketball')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Basketball')->first()->id,
                'category_number_player_id' => 2, // 10 players (5v5 basketball)
                'creator_id' => $users->where('phone', '+97455523456')->first()->id,
                'room_id' => 2, // Second created room
                'type' => 'public',
                'start_at' => Carbon::tomorrow()->setTime(20, 0), // Tomorrow 8 PM
                'end_at' => Carbon::tomorrow()->setTime(21, 0), // Tomorrow 9 PM
                'price' => 25.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'Katara Beach Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Tennis')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Tennis')->first()->id,
                'category_number_player_id' => 3, // 4 players (singles tennis)
                'creator_id' => $users->where('phone', '+97455534567')->first()->id,
                'room_id' => 3, // Third created room
                'type' => 'private',
                'start_at' => Carbon::now()->addDays(2)->setTime(17, 0), // Day after tomorrow 5 PM
                'end_at' => Carbon::now()->addDays(2)->setTime(18, 30), // Day after tomorrow 6:30 PM
                'price' => 20.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'Education City Sports Center')->first()->id,
                'category_id' => $categories->where('en_name', 'Volleyball')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Volleyball')->first()->id,
                'category_number_player_id' => 4, // 12 players (6v6 volleyball)
                'creator_id' => $users->where('phone', '+97455545678')->first()->id,
                'room_id' => 4, // Fourth created room
                'type' => 'public',
                'start_at' => Carbon::now()->addDays(3)->setTime(19, 0), // In 3 days 7 PM
                'end_at' => Carbon::now()->addDays(3)->setTime(20, 30), // In 3 days 8:30 PM
                'price' => 18.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'Lusail Marina Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Swimming')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Swimming')->first()->id,
                'category_number_player_id' => 5, // 8 players (4x4 swimming relay)
                'creator_id' => $users->where('phone', '+97455556789')->first()->id,
                'room_id' => 5, // Fifth created room
                'type' => 'public',
                'start_at' => Carbon::now()->addDays(4)->setTime(16, 0), // In 4 days 4 PM
                'end_at' => Carbon::now()->addDays(4)->setTime(17, 0), // In 4 days 5 PM
                'price' => 12.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'The Pearl-Qatar Sports Club')->first()->id,
                'category_id' => $categories->where('en_name', 'Squash')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Squash')->first()->id,
                'category_number_player_id' => 6, // 2 players (singles squash)
                'creator_id' => $users->where('phone', '+97455567890')->first()->id,
                'room_id' => 6, // Sixth created room
                'type' => 'public',
                'start_at' => Carbon::now()->addDays(5)->setTime(18, 30), // In 5 days 6:30 PM
                'end_at' => Carbon::now()->addDays(5)->setTime(19, 30), // In 5 days 7:30 PM
                'price' => 30.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'West Bay Community Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Padel')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Padel')->first()->id,
                'category_number_player_id' => 7, // 4 players (2v2 padel)
                'creator_id' => $users->where('phone', '+97455578901')->first()->id,
                'room_id' => 7, // Seventh created room
                'type' => 'public',
                'start_at' => Carbon::now()->addDays(6)->setTime(19, 0), // In 6 days 7 PM
                'end_at' => Carbon::now()->addDays(6)->setTime(20, 0), // In 6 days 8 PM
                'price' => 22.00,
                'status' => 'pending',
            ],
            [
                'playground_id' => $playgrounds->where('en_name', 'Al Wakrah Sports Complex')->first()->id,
                'category_id' => $categories->where('en_name', 'Football')->first()->id,
                'category_duration_id' => $categories->where('en_name', 'Football')->first()->id,
                'category_number_player_id' => 1, // 11 players (standard football)
                'creator_id' => $users->where('phone', '+97455589012')->first()->id,
                'room_id' => 8, // Eighth created room
                'type' => 'public',
                'start_at' => Carbon::now()->addDays(7)->setTime(20, 0), // In 7 days 8 PM
                'end_at' => Carbon::now()->addDays(7)->setTime(21, 30), // In 7 days 9:30 PM
                'price' => 16.00,
                'status' => 'pending',
            ],
        ];

        foreach ($matches as $matchData) {
            $match = GameMatch::create($matchData);

            // Create teams for the match
            $teamA = Team::create([
                'match_id' => $match->id,
                'name' => 'Team A',
            ]);

            $teamB = Team::create([
                'match_id' => $match->id,
                'name' => 'Team B',
            ]);

            // Add creator as first participant (confirmed)
            MatchParticipant::create([
                'match_id' => $match->id,
                'user_id' => $match->creator_id,
                'team_id' => $teamA->id,
                'confirmed' => true,
            ]);

            // Add some random participants
            $otherUsers = $users->where('id', '!=', $match->creator_id);
            $participantsCount = min($otherUsers->count(), 5); // Limit to 5 other participants
            $usedUsers = collect();

            for ($i = 0; $i < $participantsCount; $i++) {
                $user = $otherUsers->random();
                
                // Skip if user already used in this match
                if ($usedUsers->contains($user->id)) {
                    continue;
                }
                $usedUsers->push($user->id);
                
                $team = ($i % 2) ? $teamB : $teamA;
                
                MatchParticipant::create([
                    'match_id' => $match->id,
                    'user_id' => $user->id,
                    'team_id' => $team->id,
                    'confirmed' => rand(0, 1),
                ]);
            }

            // Create some invitations for remaining spots
            $remainingUsers = $otherUsers->whereNotIn('id', $usedUsers);
            foreach ($remainingUsers->take(3) as $user) {
                MatchInvitation::create([
                    'match_id' => $match->id,
                    'team_id' => $teamB->id,
                    'user_id' => $user->id,
                    'status' => 'pending',
                ]);
            }
        }

        // Create more diverse matches with different scenarios
        for ($i = 0; $i < 15; $i++) {
            $playground = $playgrounds->random();
            $category = $categories->random();
            $creator = $users->random();
            $room = $rooms->random(); // Assign random chat room
            
            $matchData = [
                'playground_id' => $playground->id,
                'category_id' => $category->id,
                'category_duration_id' => $category->id, // Using category as duration fallback
                'category_number_player_id' => rand(1, 8), // Random player count based on sport
                'creator_id' => $creator->id,
                'room_id' => $room->id, // Use actual chat room ID
                'type' => rand(0, 1) ? 'public' : 'private',
                'start_at' => Carbon::now()->addDays(rand(1, 30))->setTime(rand(16, 22), rand(0, 59)),
                'end_at' => Carbon::now()->addDays(rand(1, 30))->setTime(rand(17, 23), rand(0, 59)),
                'price' => rand(10, 50) + (rand(0, 99) / 100),
                'status' => rand(0, 10) > 2 ? 'pending' : (rand(0, 1) ? 'completed' : 'cancelled'),
            ];

            $match = GameMatch::create($matchData);

            // Create teams for match
            $teamA = Team::create([
                'match_id' => $match->id,
                'name' => 'Team A',
            ]);

            $teamB = Team::create([
                'match_id' => $match->id,
                'name' => 'Team B',
            ]);

            // Add creator as first participant (confirmed)
            MatchParticipant::create([
                'match_id' => $match->id,
                'user_id' => $match->creator_id,
                'team_id' => $teamA->id,
                'confirmed' => true,
            ]);

            // Add random participants
            $otherUsers = $users->where('id', '!=', $match->creator_id);
            $participantsCount = min($otherUsers->count(), rand(2, 8));
            $usedUsers = collect();

            for ($j = 0; $j < $participantsCount; $j++) {
                $user = $otherUsers->random();
                
                if ($usedUsers->contains($user->id)) {
                    continue;
                }
                $usedUsers->push($user->id);
                
                $team = ($j % 2) ? $teamB : $teamA;
                
                MatchParticipant::create([
                    'match_id' => $match->id,
                    'user_id' => $user->id,
                    'team_id' => $team->id,
                    'confirmed' => rand(0, 10) > 3,
                ]);
            }

            // Create some invitations for remaining spots
            $remainingUsers = $otherUsers->whereNotIn('id', $usedUsers);
            foreach ($remainingUsers->take(rand(1, 5)) as $user) {
                MatchInvitation::create([
                    'match_id' => $match->id,
                    'team_id' => $teamB->id,
                    'user_id' => $user->id,
                    'status' => 'pending',
                ]);
            }
        }
    }
}
