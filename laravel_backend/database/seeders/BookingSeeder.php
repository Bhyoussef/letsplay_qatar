<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use App\Models\Playground;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Get specific test user for booking associations
        $testUser = User::where('email', 'ahmed@letsplay.qa')->first();
        $users = User::where('phone', 'like', '+974555%')->get();
        $playgrounds = Playground::all();
        $categories = Category::all();

        if (!$testUser || $playgrounds->count() < 1) {
            $this->command->warn('Need test user and at least 1 playground to create bookings');
            return;
        }

        // Create specific bookings for test user (ahmed@letsplay.qa)
        $specificBookings = [
            [
                'user_id' => $testUser->id, // Use test user ID
                'match_id' => 1,
                'amount' => 15.00,
                'status' => 'paid',
            ],
            [
                'user_id' => $testUser->id, // Use test user ID
                'match_id' => 2,
                'amount' => 25.00,
                'status' => 'pending',
            ],
            [
                'user_id' => $testUser->id, // Use test user ID
                'match_id' => 3,
                'amount' => 20.00,
                'status' => 'paid',
            ],
            [
                'user_id' => $testUser->id, // Use test user ID
                'match_id' => 4,
                'amount' => 18.00,
                'status' => 'cancelled',
            ],
        ];

        // Create more diverse bookings for test user
        for ($i = 0; $i < 16; $i++) {
            $bookingData = [
                'user_id' => $testUser->id, // Use test user ID for all bookings
                'match_id' => rand(1, 20), // Assuming we have matches
                'amount' => rand(10, 100) + (rand(0, 99) / 100),
                'status' => rand(0, 10) > 2 ? 'paid' : (rand(0, 1) ? 'pending' : 'cancelled'),
                'created_at' => Carbon::now()->subDays(rand(0, 30)),
                'updated_at' => Carbon::now()->subDays(rand(0, 29)),
            ];

            $booking = Booking::create($bookingData);

            // Create payment record based on status
            if ($booking->status === 'paid') {
                Payment::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'amount' => $booking->amount,
                    'dibsy_status' => 'completed',
                    'result' => true,
                    'message' => 'Payment successful',
                    'created_at' => $booking->created_at,
                ]);
            } elseif ($booking->status === 'cancelled') {
                Payment::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'amount' => $booking->amount,
                    'dibsy_status' => 'refunded',
                    'result' => false,
                    'message' => 'Payment refunded',
                    'created_at' => $booking->created_at,
                ]);
            }
        }
    }
}
