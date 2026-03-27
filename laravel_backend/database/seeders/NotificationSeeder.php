<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->count() < 1) {
            $this->command->warn('Need at least 1 user to create notifications');
            return;
        }

        $notifications = [
            // Match notifications
            [
                'user_id' => $users->where('phone', '+97455512345')->first()->id,
                'type' => 'match_invitation',
                'title' => 'New Match Invitation',
                'message' => 'You have been invited to join a football match at Al Duhail Sports Complex tomorrow at 6 PM.',
                'data' => json_encode(['match_id' => 1, 'playground' => 'Al Duhail Sports Complex']),
                'read_at' => null,
                'created_at' => Carbon::now()->subHours(2),
            ],
            [
                'user_id' => $users->where('phone', '+97455523456')->first()->id,
                'type' => 'match_confirmation',
                'title' => 'Match Confirmed',
                'message' => 'Your basketball match at Aspire Zone Sports Hall has been confirmed for tomorrow at 8 PM.',
                'data' => json_encode(['match_id' => 2, 'playground' => 'Aspire Zone Sports Hall']),
                'read_at' => Carbon::now()->subHour(),
                'created_at' => Carbon::now()->subHours(3),
            ],
            [
                'user_id' => $users->where('phone', '+97455534567')->first()->id,
                'type' => 'match_reminder',
                'title' => 'Match Reminder',
                'message' => 'Reminder: Your tennis match at Katara Beach Sports is scheduled for tomorrow at 5 PM.',
                'data' => json_encode(['match_id' => 3, 'playground' => 'Katara Beach Sports']),
                'read_at' => null,
                'created_at' => Carbon::now()->subHours(1),
            ],
            
            // Booking notifications
            [
                'user_id' => $users->where('phone', '+97455545678')->first()->id,
                'type' => 'booking_confirmation',
                'title' => 'Booking Confirmed',
                'message' => 'Your booking at Education City Sports Center has been confirmed for tomorrow at 7 PM.',
                'data' => json_encode(['booking_id' => 4, 'playground' => 'Education City Sports Center']),
                'read_at' => Carbon::now()->subMinutes(30),
                'created_at' => Carbon::now()->subHours(4),
            ],
            [
                'user_id' => $users->where('phone', '+97455556789')->first()->id,
                'type' => 'payment_received',
                'title' => 'Payment Received',
                'message' => 'Payment of 220.00 QAR for your Lusail Marina Sports booking has been received.',
                'data' => json_encode(['booking_id' => 5, 'amount' => 220.00]),
                'read_at' => Carbon::now()->subMinutes(45),
                'created_at' => Carbon::now()->subHours(5),
            ],
            [
                'user_id' => $users->where('phone', '+97455589012')->first()->id,
                'type' => 'booking_cancelled',
                'title' => 'Booking Cancelled',
                'message' => 'Your booking at Al Wakrah Sports Complex has been cancelled. Refund processed.',
                'data' => json_encode(['booking_id' => 8, 'refund_amount' => 130.00]),
                'read_at' => Carbon::now()->subMinutes(15),
                'created_at' => Carbon::now()->subHours(6),
            ],
            
            // Tournament notifications
            [
                'user_id' => $users->where('phone', '+97455512345')->first()->id,
                'type' => 'tournament_announcement',
                'title' => 'New Tournament Announced',
                'message' => 'Qatar Football Championship 2024 is now open for registration. Join the competition!',
                'data' => json_encode(['tournament_id' => 1, 'name' => 'Qatar Football Championship 2024']),
                'read_at' => null,
                'created_at' => Carbon::now()->subHours(8),
            ],
            [
                'user_id' => $users->where('phone', '+97455523456')->first()->id,
                'type' => 'tournament_registration',
                'title' => 'Tournament Registration Confirmed',
                'message' => 'Your team registration for Doha Basketball League has been confirmed.',
                'data' => json_encode(['tournament_id' => 2, 'team_name' => 'Team A']),
                'read_at' => Carbon::now()->subHours(10),
                'created_at' => Carbon::now()->subHours(12),
            ],
            
            // System notifications
            [
                'user_id' => $users->where('phone', '+97412345678')->first()->id,
                'type' => 'system_update',
                'title' => 'System Update',
                'message' => 'New features have been added to the app including enhanced match filters and improved chat functionality.',
                'data' => json_encode(['version' => '2.1.0', 'features' => ['filters', 'chat']]),
                'read_at' => Carbon::now()->subHours(24),
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'user_id' => $users->where('phone', '+97487654321')->first()->id,
                'type' => 'welcome',
                'title' => 'Welcome to Let\'s Play!',
                'message' => 'Welcome to Let\'s Play! Explore our sports facilities and join matches in your area.',
                'data' => json_encode(['tutorial' => true]),
                'read_at' => Carbon::now()->subDays(1),
                'created_at' => Carbon::now()->subDays(3),
            ],
            
            // Review notifications
            [
                'user_id' => $users->where('phone', '+97466611111')->first()->id,
                'type' => 'new_review',
                'title' => 'New Review Received',
                'message' => 'Your venue received a 5-star review from a happy customer!',
                'data' => json_encode(['review_id' => 1, 'rating' => 5]),
                'read_at' => null,
                'created_at' => Carbon::now()->subMinutes(20),
            ],
            [
                'user_id' => $users->where('phone', '+97466622222')->first()->id,
                'type' => 'review_reminder',
                'title' => 'Review Your Experience',
                'message' => 'How was your recent booking? Share your experience with the community.',
                'data' => json_encode(['booking_id' => 3]),
                'read_at' => null,
                'created_at' => Carbon::now()->subHours(7),
            ],
            
            // Friend notifications
            [
                'user_id' => $users->where('phone', '+97455534567')->first()->id,
                'type' => 'friend_request',
                'title' => 'New Friend Request',
                'message' => 'Mohammed Al-Kuwari has sent you a friend request.',
                'data' => json_encode(['user_id' => 3, 'name' => 'Mohammed Al-Kuwari']),
                'read_at' => Carbon::now()->subMinutes(10),
                'created_at' => Carbon::now()->subHours(9),
            ],
            [
                'user_id' => $users->where('phone', '+97455545678')->first()->id,
                'type' => 'friend_accepted',
                'title' => 'Friend Request Accepted',
                'message' => 'Fatima Al-Hammadi has accepted your friend request.',
                'data' => json_encode(['user_id' => 4, 'name' => 'Fatima Al-Hammadi']),
                'read_at' => Carbon::now()->subMinutes(5),
                'created_at' => Carbon::now()->subHours(11),
            ],
        ];

        foreach ($notifications as $notificationData) {
            Notification::create($notificationData);
        }
    }
}
