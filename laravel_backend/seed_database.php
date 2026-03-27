<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Database\Seeder;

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

// Seed all data
echo "📊 Seeding database with comprehensive test data...\n";
$seeder = new \Database\Seeders\DatabaseSeeder();
$seeder->run();

echo "✅ Database seeding completed successfully!\n";
echo "\n📈 Database Statistics:\n";

// Display statistics
echo "Users: " . \App\Models\User::count() . "\n";
echo "Playgrounds: " . \App\Models\Playground::count() . "\n";
echo "Matches: " . \App\Models\GameMatch::count() . "\n";
echo "Bookings: " . \App\Models\Booking::count() . "\n";
echo "Reviews: " . \App\Models\Review::count() . "\n";
echo "Tournaments: " . \App\Models\Tournament::count() . "\n";
echo "Leagues: " . \App\Models\League::count() . "\n";
echo "Notifications: " . \App\Models\Notification::count() . "\n";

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
    echo "- Match ID: {$match->id} - {$match->category->en_name} at {$match->playground->en_name}\n";
}

echo "\n🎉 Database is now ready for comprehensive testing!\n";
