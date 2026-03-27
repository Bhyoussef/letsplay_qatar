<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Playground;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('phone', 'like', '+974555%')->get();
        $playgrounds = Playground::all();

        if ($users->count() < 1 || $playgrounds->count() < 1) {
            $this->command->warn('Need at least 1 user and 1 playground to create reviews');
            return;
        }

        $reviews = [
            [
                'user_id' => $users->where('phone', '+97455512345')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Al Duhail Sports Complex')->first()->id,
                'rating' => 5,
                'comment' => 'Excellent facility with well-maintained fields. The artificial turf is top quality and the lighting is perfect for evening games. Changing rooms are clean and spacious.',
                'created_at' => Carbon::now()->subDays(5),
            ],
            [
                'user_id' => $users->where('phone', '+97455523456')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Al Duhail Sports Complex')->first()->id,
                'rating' => 4,
                'comment' => 'Great sports complex, very professional. Only minor issue is limited parking during peak hours. Overall highly recommended.',
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'user_id' => $users->where('phone', '+97455534567')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Aspire Zone Sports Hall')->first()->id,
                'rating' => 5,
                'comment' => 'World-class facility! The basketball courts are Olympic standard and the air conditioning is excellent. A bit pricey but worth every riyal.',
                'created_at' => Carbon::now()->subDays(7),
            ],
            [
                'user_id' => $users->where('phone', '+97455545678')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Katara Beach Sports')->first()->id,
                'rating' => 5,
                'comment' => 'Absolutely stunning location! Playing beach volleyball with the sea view is incredible. The facilities are well-maintained and the staff is very helpful.',
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'user_id' => $users->where('phone', '+97455556789')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Katara Beach Sports')->first()->id,
                'rating' => 4,
                'comment' => 'Beautiful location and great atmosphere. The beach courts are well-maintained. Can get crowded on weekends, so book in advance.',
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'user_id' => $users->where('phone', '+97455567890')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Education City Sports Center')->first()->id,
                'rating' => 4,
                'comment' => 'Modern facility with smart features. The technology integration is impressive. Good value for money and easy to access.',
                'created_at' => Carbon::now()->subDays(4),
            ],
            [
                'user_id' => $users->where('phone', '+97455578901')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Lusail Marina Sports')->first()->id,
                'rating' => 5,
                'comment' => 'Premium facility with luxury amenities. The waterfront views are breathtaking. Perfect for special occasions or corporate events.',
                'created_at' => Carbon::now()->subDays(6),
            ],
            [
                'user_id' => $users->where('phone', '+97455589012')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'The Pearl-Qatar Sports Club')->first()->id,
                'rating' => 5,
                'comment' => 'Exclusive and luxurious. The member privileges make it worth the premium price. Tennis courts are pristine and the clubhouse is amazing.',
                'created_at' => Carbon::now()->subDays(8),
            ],
            [
                'user_id' => $users->where('phone', '+97455512345')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'West Bay Community Sports')->first()->id,
                'rating' => 3,
                'comment' => 'Good community facility with affordable prices. Great for families. Equipment is a bit dated but functional. Staff is friendly.',
                'created_at' => Carbon::now()->subDays(9),
            ],
            [
                'user_id' => $users->where('phone', '+97455523456')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Al Wakrah Sports Complex')->first()->id,
                'rating' => 4,
                'comment' => 'Great facility in Al Wakrah. The FIFA-standard football field is excellent. Good for serious players. Parking is convenient.',
                'created_at' => Carbon::now()->subDays(10),
            ],
            [
                'user_id' => $users->where('phone', '+97455534567')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Aspire Zone Sports Hall')->first()->id,
                'rating' => 4,
                'comment' => 'Professional facility with excellent equipment. The climate control is perfect for Qatar weather. Booking system could be improved.',
                'created_at' => Carbon::now()->subDays(11),
            ],
            [
                'user_id' => $users->where('phone', '+97455545678')->first()->id,
                'playground_id' => $playgrounds->where('en_name', 'Education City Sports Center')->first()->id,
                'rating' => 5,
                'comment' => 'Sustainable design and modern technology make this place stand out. The smart booking system is very convenient. Highly recommend!',
                'created_at' => Carbon::now()->subDays(12),
            ],
        ];

        // Create more diverse reviews
        for ($i = 0; $i < 30; $i++) {
            $user = $users->random();
            $playground = $playgrounds->random();
            
            $reviewData = [
                'user_id' => $user->id,
                'playground_id' => $playground->id,
                'rating' => rand(3, 5),
                'comment' => $this->getRandomComment(),
                'status' => rand(0, 10) > 2 ? 'approved' : 'pending',
                'created_at' => Carbon::now()->subDays(rand(1, 60)),
                'updated_at' => Carbon::now()->subDays(rand(0, 59)),
            ];

            Review::create($reviewData);
        }
    }

    private function getRandomComment(): string
    {
        $comments = [
            'Excellent facility with professional staff and well-maintained equipment.',
            'Great location and easy to access. Parking is convenient.',
            'Top-quality venue with modern amenities. Highly recommended!',
            'Good value for money. Facilities are clean and well-organized.',
            'Outstanding experience! The staff is very helpful and professional.',
            'Perfect for both casual and serious players. Great atmosphere.',
            'Well-maintained facilities with excellent lighting for evening games.',
            'Modern sports complex with smart technology integration.',
            'Beautiful location with stunning views. Great for events.',
            'Professional facility with Olympic-standard equipment.',
            'Clean and spacious changing rooms. Very family-friendly.',
            'Excellent booking system and customer service.',
            'Great variety of sports options. Something for everyone.',
            'Premium facility with luxury amenities. Worth the price.',
            'Sustainable design and eco-friendly features. Impressive!',
            'Community-focused center with affordable pricing.',
            'State-of-the-art equipment and professional staff.',
            'Perfect for tournaments and competitive matches.',
            'Relaxing atmosphere with beautiful surroundings.',
        ];

        return $comments[array_rand($comments)];
    }
}
