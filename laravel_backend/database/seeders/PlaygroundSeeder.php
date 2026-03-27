<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Playground;
use App\Models\PlaygroundTag;
use App\Models\PlaygroundWorkingShift;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlaygroundSeeder extends Seeder
{
    public function run(): void
    {
        $merchant = User::first();
        $football = Category::where('en_name', 'Football')->first();
        $padel    = Category::where('en_name', 'Padel')->first();

        $pg1 = Playground::firstOrCreate(['en_name' => 'Al Waab Sports Complex'], [
            'merchant_id'    => $merchant->id,
            'ar_name'        => 'مجمع الوعب الرياضي',
            'en_description' => 'Premium football and padel facility in the heart of Doha.',
            'ar_description' => 'منشأة متميزة لكرة القدم والبادل في قلب الدوحة.',
            'grass_type_en'  => 'Artificial Turf',
            'grass_type_ar'  => 'عشب صناعي',
            'full_address'   => 'Al Waab Street, Doha, Qatar',
            'latitude'       => 25.2854,
            'longitude'      => 51.4396,
            'price'          => 150.00,
            'status'         => 'active',
        ]);

        $pg1->categories()->syncWithoutDetaching([$football->id, $padel->id]);

        foreach (['Floodlights', 'Parking', 'Changing Rooms'] as $tag) {
            PlaygroundTag::firstOrCreate(['playground_id' => $pg1->id, 'name_en' => $tag]);
        }

        foreach (['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day) {
            PlaygroundWorkingShift::firstOrCreate([
                'playground_id' => $pg1->id, 'day' => $day, 'shift' => 1,
            ], ['open_at' => '08:00', 'close_at' => '14:00']);

            PlaygroundWorkingShift::firstOrCreate([
                'playground_id' => $pg1->id, 'day' => $day, 'shift' => 2,
            ], ['open_at' => '16:00', 'close_at' => '23:00']);
        }
    }
}
