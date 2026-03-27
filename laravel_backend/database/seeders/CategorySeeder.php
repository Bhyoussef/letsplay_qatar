<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryDuration;
use App\Models\CategoryPlayerCount;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $sports = [
            ['en_name' => 'Football',   'ar_name' => 'كرة القدم',    'icon' => 'football.svg'],
            ['en_name' => 'Basketball', 'ar_name' => 'كرة السلة',    'icon' => 'basketball.svg'],
            ['en_name' => 'Volleyball', 'ar_name' => 'كرة الطائرة',  'icon' => 'volleyball.svg'],
            ['en_name' => 'Tennis',     'ar_name' => 'تنس',          'icon' => 'tennis.svg'],
            ['en_name' => 'Squash',     'ar_name' => 'اسكواش',       'icon' => 'squash.svg'],
            ['en_name' => 'Padel',      'ar_name' => 'بادل',         'icon' => 'padel.svg'],
            ['en_name' => 'Padbol',     'ar_name' => 'باد بول',      'icon' => 'padbol.svg'],
            ['en_name' => 'Badminton',  'ar_name' => 'ريشة طائرة',   'icon' => 'badminton.svg'],
        ];

        $playerCounts = [
            'Football'   => [5, 7, 11],
            'Basketball' => [3, 5],
            'Volleyball' => [6],
            'Tennis'     => [1, 2],
            'Squash'     => [1],
            'Padel'      => [2],
            'Padbol'     => [2],
            'Badminton'  => [1, 2],
        ];

        foreach ($sports as $sportData) {
            $cat = Category::firstOrCreate(['en_name' => $sportData['en_name']], $sportData);

            // Durations: 30, 60, 90 min for all sports
            foreach ([30, 60, 90] as $duration) {
                CategoryDuration::firstOrCreate(['category_id' => $cat->id, 'duration' => $duration]);
            }

            // Player counts per sport
            foreach ($playerCounts[$sportData['en_name']] ?? [5] as $count) {
                CategoryPlayerCount::firstOrCreate([
                    'category_id'  => $cat->id,
                    'players_count' => $count,
                ]);
            }
        }
    }
}
