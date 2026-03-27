<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['phone' => '+97412345678'], [
            'first_name' => 'Ahmed',
            'last_name'  => 'Al-Rashidi',
            'email'      => 'ahmed@letsplay.qa',
            'password'   => Hash::make('password'),
            'gender'     => 'male',
            'phone_verified_at' => now(),
        ]);

        User::firstOrCreate(['phone' => '+97487654321'], [
            'first_name' => 'Sara',
            'last_name'  => 'Al-Mansoori',
            'email'      => 'sara@letsplay.qa',
            'password'   => Hash::make('password'),
            'gender'     => 'female',
            'phone_verified_at' => now(),
        ]);
    }
}
