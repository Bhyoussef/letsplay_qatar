<?php

namespace Database\Seeders;

use App\Models\Tournament;
use App\Models\User;
use App\Models\Playground;
use App\Models\Category;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('phone', 'like', '+974555%')->get();
        $playgrounds = Playground::all();
        $categories = Category::all();

        if ($users->count() < 4 || $playgrounds->count() < 1) {
            $this->command->warn('Need at least 4 users and 1 playground to create tournaments');
            return;
        }

        $tournaments = [
            [
                'name' => 'Qatar Football Championship 2024',
                'description' => 'Annual football championship featuring the best amateur teams in Qatar',
                'playground_id' => $playgrounds->where('en_name', 'Al Duhail Sports Complex')->first()->id,
                'category_id' => $categories->where('en_name', 'Football')->first()->id,
                'organizer_id' => $users->where('phone', '+97455512345')->first()->id,
                'max_teams' => 16,
                'registration_fee' => 500.00,
                'prize_pool' => 5000.00,
                'registration_deadline' => Carbon::now()->addDays(7),
                'start_at' => Carbon::now()->addDays(14),
                'end_at' => Carbon::now()->addDays(21),
                'status' => 'registration',
                'format' => 'knockout',
                'image' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'Doha Basketball League',
                'description' => 'Competitive basketball league for all skill levels',
                'playground_id' => $playgrounds->where('en_name', 'Aspire Zone Sports Hall')->first()->id,
                'category_id' => $categories->where('en_name', 'Basketball')->first()->id,
                'organizer_id' => $users->where('phone', '+97455523456')->first()->id,
                'max_teams' => 12,
                'registration_fee' => 300.00,
                'prize_pool' => 3000.00,
                'registration_deadline' => Carbon::now()->addDays(5),
                'start_at' => Carbon::now()->addDays(10),
                'end_at' => Carbon::now()->addDays(30),
                'status' => 'registration',
                'format' => 'round_robin',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'Beach Volleyball Tournament',
                'description' => 'Exciting beach volleyball tournament on Katara Beach',
                'playground_id' => $playgrounds->where('en_name', 'Katara Beach Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Volleyball')->first()->id,
                'organizer_id' => $users->where('phone', '+97455534567')->first()->id,
                'max_teams' => 24,
                'registration_fee' => 150.00,
                'prize_pool' => 2000.00,
                'registration_deadline' => Carbon::now()->addDays(3),
                'start_at' => Carbon::now()->addDays(7),
                'end_at' => Carbon::now()->addDays(8),
                'status' => 'registration',
                'format' => 'knockout',
                'image' => 'https://images.unsplash.com/photo-1505228395891-9a51e7e86bf6?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'Padel Tennis Championship',
                'description' => 'Premier padel tennis championship in Qatar',
                'playground_id' => $playgrounds->where('en_name', 'West Bay Community Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Padel')->first()->id,
                'organizer_id' => $users->where('phone', '+97455545678')->first()->id,
                'max_teams' => 32,
                'registration_fee' => 200.00,
                'prize_pool' => 2500.00,
                'registration_deadline' => Carbon::now()->addDays(10),
                'start_at' => Carbon::now()->addDays(17),
                'end_at' => Carbon::now()->addDays(19),
                'status' => 'upcoming',
                'format' => 'knockout',
                'image' => 'https://images.unsplash.com/photo-1598266919852-2ecc3e4c514d?w=600&h=400&fit=crop',
            ],
            [
                'name' => 'Swimming Gala 2024',
                'description' => 'Annual swimming competition for all age groups',
                'playground_id' => $playgrounds->where('en_name', 'Lusail Marina Sports')->first()->id,
                'category_id' => $categories->where('en_name', 'Swimming')->first()->id,
                'organizer_id' => $users->where('phone', '+97455556789')->first()->id,
                'max_teams' => 50,
                'registration_fee' => 100.00,
                'prize_pool' => 1500.00,
                'registration_deadline' => Carbon::now()->addDays(14),
                'start_at' => Carbon::now()->addDays(21),
                'end_at' => Carbon::now()->addDays(22),
                'status' => 'upcoming',
                'format' => 'timed',
                'image' => 'https://images.unsplash.com/photo-1515263487992-01badd84e852?w=600&h=400&fit=crop',
            ],
        ];

        foreach ($tournaments as $tournamentData) {
            $tournament = Tournament::create($tournamentData);

            // Create some registered teams for tournaments in registration status
            if ($tournament->status === 'registration') {
                $teamCount = min(8, $users->count() / 2);
                for ($i = 1; $i <= $teamCount; $i++) {
                    $teamUsers = $users->random(2);
                    $team = Team::create([
                        'tournament_id' => $tournament->id,
                        'name' => 'Team ' . chr(64 + $i), // A, B, C, D...
                        'captain_id' => $teamUsers->first()->id,
                        'status' => 'registered',
                        'registration_fee_paid' => true,
                    ]);

                    // Add team members
                    foreach ($teamUsers as $user) {
                        DB::table('team_members')->insert([
                            'team_id' => $team->id,
                            'user_id' => $user->id,
                            'joined_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
