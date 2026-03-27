<?php

namespace Database\Seeders;

use App\Models\League;
use App\Models\User;
use App\Models\Playground;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class LeagueSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('phone', 'like', '+974555%')->get();
        $playgrounds = Playground::all();
        $categories = Category::all();

        if ($users->count() < 4 || $playgrounds->count() < 1) {
            $this->command->warn('Need at least 4 users and 1 playground to create leagues');
            return;
        }

        $leagues = [
            [
                'name' => 'Qatar Premier Football League',
                'description' => 'Top-tier amateur football league in Qatar with weekly matches',
                'playground_id' => $playgrounds->where('en_name', 'Education City Sports Center')->first()->id,
                'category_id' => $categories->where('en_name', 'Football')->first()->id,
                'organizer_id' => $users->where('phone', '+97412345678')->first()->id,
                'max_teams' => 20,
                'registration_fee' => 1000.00,
                'prize_pool' => 10000.00,
                'registration_deadline' => Carbon::now()->addDays(30),
                'start_at' => Carbon::now()->addDays(45),
                'end_at' => Carbon::now()->addDays(120),
                'status' => 'active',
                'format' => 'round_robin',
                'match_day' => 'friday',
                'image' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'Doha Corporate Basketball League',
                'description' => 'Exclusive basketball league for corporate teams',
                'playground_id' => $playgrounds->where('en_name', 'Aspire Zone Sports Hall')->first()->id,
                'category_id' => $categories->where('en_name', 'Basketball')->first()->id,
                'organizer_id' => $users->where('phone', '+97487654321')->first()->id,
                'max_teams' => 16,
                'registration_fee' => 800.00,
                'prize_pool' => 8000.00,
                'registration_deadline' => Carbon::now()->addDays(20),
                'start_at' => Carbon::now()->addDays(35),
                'end_at' => Carbon::now()->addDays(90),
                'status' => 'registration',
                'format' => 'round_robin',
                'match_day' => 'wednesday',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'West Bay Padel League',
                'description' => 'Competitive padel league with weekly matches and social events',
                'playground_id' => $playgrounds->where('en_name', 'West Bay Community Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Padel')->first()->id,
                'organizer_id' => $users->where('phone', '+97455512345')->first()->id,
                'max_teams' => 24,
                'registration_fee' => 400.00,
                'prize_pool' => 4000.00,
                'registration_deadline' => Carbon::now()->addDays(15),
                'start_at' => Carbon::now()->addDays(30),
                'end_at' => Carbon::now()->addDays(75),
                'status' => 'registration',
                'format' => 'round_robin',
                'match_day' => 'tuesday',
                'image' => 'https://images.unsplash.com/photo-1598266919852-2ecc3e4c514d?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'Katara Beach Volleyball Series',
                'description' => 'Summer beach volleyball series with stunning sea views',
                'playground_id' => $playgrounds->where('en_name', 'Katara Beach Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Volleyball')->first()->id,
                'organizer_id' => $users->where('phone', '+97455523456')->first()->id,
                'max_teams' => 32,
                'registration_fee' => 300.00,
                'prize_pool' => 3000.00,
                'registration_deadline' => Carbon::now()->addDays(10),
                'start_at' => Carbon::now()->addDays(25),
                'end_at' => Carbon::now()->addDays(60),
                'status' => 'upcoming',
                'format' => 'round_robin',
                'match_day' => 'thursday',
                'image' => 'https://images.unsplash.com/photo-1505228395891-9a51e7e86bf6?w=600&h=400&fit=crop',
            ],
        ];

        foreach ($leagues as $leagueData) {
            $league = League::create($leagueData);

            // Create league standings for active leagues
            if ($league->status === 'active') {
                $teamCount = min(12, $users->count() / 2);
                for ($i = 1; $i <= $teamCount; $i++) {
                    DB::table('league_standings')->insert([
                        'league_id' => $league->id,
                        'team_name' => 'Team ' . chr(64 + $i),
                        'played' => rand(0, 5),
                        'won' => rand(0, 5),
                        'drawn' => rand(0, 3),
                        'lost' => rand(0, 5),
                        'goals_for' => rand(5, 20),
                        'goals_against' => rand(3, 15),
                        'points' => rand(0, 15),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
