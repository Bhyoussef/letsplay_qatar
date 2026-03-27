<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            [
                'name' => 'Team Alpha',
                'description' => 'Competitive sports team',
                'creator_id' => User::first()->id,
            ],
            [
                'name' => 'Team Beta',
                'description' => 'Casual sports enthusiasts',
                'creator_id' => User::first()->id,
            ],
        ];

        foreach ($teams as $teamData) {
            Team::firstOrCreate(['name' => $teamData['name']], $teamData);
        }
    }
}
