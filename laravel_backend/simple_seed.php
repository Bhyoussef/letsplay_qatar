<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

echo "🌱 Starting comprehensive database seeding...\n";

// Clear existing data
echo "🗑️ Clearing existing data...\n";
$kernel->call('db:wipe');

// Run migrations
echo "🔧 Running migrations...\n";
$kernel->call('migrate:fresh', ['--seed' => false]);

// Seed only existing models
echo "📊 Seeding database with comprehensive test data...\n";
$kernel->call('db:seed', ['--class' => 'Database\\Seeders\\UserSeeder']);
$kernel->call('db:seed', ['--class' => 'Database\\Seeders\\CategorySeeder']);
$kernel->call('db:seed', ['--class' => 'Database\\Seeders\\PlaygroundSeeder']);
$kernel->call('db:seed', ['--class' => 'Database\\Seeders\\MatchSeeder']);
$kernel->call('db:seed', ['--class' => 'Database\\Seeders\\BookingSeeder']);
$kernel->call('db:seed', ['--class' => 'Database\\Seeders\\ReviewSeeder']);

echo "✅ Database seeding completed successfully!\n";
echo "\n📈 Database Statistics:\n";

// Display statistics
echo "Users: " . \App\Models\User::count() . "\n";
echo "Playgrounds: " . \App\Models\Playground::count() . "\n";
echo "Categories: " . \App\Models\Category::count() . "\n";
echo "Matches: " . \App\Models\GameMatch::count() . "\n";
echo "Bookings: " . \App\Models\Booking::count() . "\n";
echo "Reviews: " . \App\Models\Review::count() . "\n";
echo "Teams: " . \App\Models\Team::count() . "\n";

echo "\n🎯 Test Users Created:\n";
$users = \App\Models\User::take(5)->get();
foreach ($users as $user) {
    echo "- {$user->first_name} {$user->last_name} ({$user->email}) - {$user->phone}\n";
}

echo "\n🏟️ Sample Playgrounds:\n";
$playgrounds = \App\Models\Playground::take(3)->get();
foreach ($playgrounds as $playground) {
    echo "- {$playground->en_name} ({$playground->price} QAR/hour)\n";
}

echo "\n⚽ Recent Matches:\n";
$matches = \App\Models\GameMatch::latest()->take(3)->get();
foreach ($matches as $match) {
    $categoryName = $match->category ? $match->category->en_name : 'Unknown';
    $playgroundName = $match->playground ? $match->playground->en_name : 'Unknown';
    echo "- Match ID: {$match->id} - {$categoryName} at {$playgroundName}\n";
}

echo "\n💰 Recent Bookings:\n";
$bookings = \App\Models\Booking::latest()->take(3)->get();
foreach ($bookings as $booking) {
    echo "- Booking ID: {$booking->id} - {$booking->amount} QAR ({$booking->status})\n";
}

echo "\n⭐ Recent Reviews:\n";
$reviews = \App\Models\Review::latest()->take(3)->get();
foreach ($reviews as $review) {
    $playgroundName = $review->playground ? $review->playground->en_name : 'Unknown';
    echo "- Review: {$review->rating}/5 stars for {$playgroundName}\n";
}

echo "\n🎉 Database is now ready for comprehensive testing!\n";
echo "\n📱 Test Login Credentials:\n";
echo "Email: ahmed@letsplay.qa | Password: password\n";
echo "Email: mohammed.alkuwari@email.com | Password: password\n";
echo "Email: fatima.hammadi@email.com | Password: password\n";
echo "Email: ali.thani@email.com | Password: password\n";
echo "Email: mariam.khalifa@email.com | Password: password\n";
