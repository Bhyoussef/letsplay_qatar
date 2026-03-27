<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->count() < 2) {
            $this->command->warn('Need at least 2 users to create rooms');
            return;
        }

        // Create chat rooms for private matches and group chats
        $roomCount = 0;
        for ($i = 0; $i < 10; $i++) {
            Room::create([
                'created_at' => Carbon::now()->subMinutes(rand(1, 1440)), // Created within last 24 hours
            ]);
            $roomCount++;
        }

        $this->command->info('Created ' . $roomCount . ' chat rooms');
    }
}
