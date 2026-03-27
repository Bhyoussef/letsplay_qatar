<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\PlaygroundController;
use App\Http\Controllers\API\MatchController;
use App\Http\Controllers\API\BookingController;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\API\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes - Let's Play App
|--------------------------------------------------------------------------
*/

// ─── Public Auth Routes ───────────────────────────────────────────────────────
Route::post('sendotp', [AuthController::class, 'sendOtp']);
Route::post('signin', [AuthController::class, 'login']);
Route::post('signup', [AuthController::class, 'register']);
Route::post('forgot-password', [AuthController::class, 'forgotPassword']);

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('verifyToken', [AuthController::class, 'verifyToken']);
    Route::post('logout', [AuthController::class, 'logout']);

    // User Profile
    Route::get('user', [UserController::class, 'profile']);
    Route::post('user/info/update', [UserController::class, 'updateInfo']);
    Route::post('user/picture/update', [UserController::class, 'updateAvatar']);
    Route::post('user/password/update', [UserController::class, 'changePassword']);
    Route::get('user/counts', [UserController::class, 'engagementCounts']);
    Route::get('user/sports', [UserController::class, 'sportsEngaged']);
    Route::get('user/clubs', [UserController::class, 'clubs']);
    Route::get('user/frequent_players', [UserController::class, 'frequentPlayers']);

    // Favourite Categories
    Route::get('user/favorite_categories', [UserController::class, 'favCategories']);
    Route::put('user/favorite_categories/update', [UserController::class, 'updateFavCategories']);

    // Categories
    Route::get('categories', [CategoryController::class, 'index']);

    // Playgrounds
    Route::post('playgrounds/category', [PlaygroundController::class, 'listByCategory']);
    Route::post('playgrounds/details/{id}', [PlaygroundController::class, 'show']);
    Route::put('playgrounds/favorite/{id}', [PlaygroundController::class, 'toggleFavourite']);
    Route::get('playgrounds/favorite', [PlaygroundController::class, 'listFavourites']);
    Route::post('playgrounds/available', [PlaygroundController::class, 'checkAvailability']);

    // Home
    Route::post('home', [SearchController::class, 'home']);
    Route::post('home/search', [SearchController::class, 'search']);

    // Matches
    Route::get('matches/details/{id}', [MatchController::class, 'show']);
    Route::post('matches/public', [MatchController::class, 'publicMatches']);
    Route::post('matches/create', [MatchController::class, 'store']);
    Route::get('matches/create/settings/{sportId}', [MatchController::class, 'createSettings']);
    Route::post('matches/available-playground', [MatchController::class, 'availablePlayground']);
    Route::post('matches/join', [MatchController::class, 'join']);
    Route::post('matches/invitation', [MatchController::class, 'invite']);
    Route::post('matches/invitation/cancel/{matchId}', [MatchController::class, 'cancelInvitation']);
    Route::post('matches/participant/cancel/{matchId}', [MatchController::class, 'cancelParticipation']);
    Route::get('matches/score', [MatchController::class, 'scorableMatches']);
    Route::post('matches/add-score', [MatchController::class, 'addScore']);
    Route::get('matches/players', [MatchController::class, 'listPlayers']);

    // Bookings
    Route::get('booking/{type}', [BookingController::class, 'index']);

    // Chat Rooms (Match)
    Route::get('rooms', [ChatController::class, 'matchRooms']);
    Route::get('rooms/{matchId}', [ChatController::class, 'matchRoomMessages']);
    Route::post('rooms/send-message', [ChatController::class, 'sendMatchMessage']);
    Route::post('rooms/join/{roomId}', [ChatController::class, 'joinRoom']);
    Route::post('rooms/leave/{roomId}', [ChatController::class, 'leaveRoom']);

    // Friend Chat
    Route::get('friend_messages', [ChatController::class, 'friendRooms']);
    Route::get('friend_messages/latest/{roomId}', [ChatController::class, 'friendRoomMessages']);
    Route::post('friend_messages/send', [ChatController::class, 'sendFriendMessage']);

    // Payments
    Route::post('dibsy/pay', [PaymentController::class, 'pay']);
    Route::get('dibsy/customer/card', [PaymentController::class, 'getCards']);
    Route::post('dibsy/customer/card/delete', [PaymentController::class, 'deleteCard']);

    // Notifications
    Route::post('fcm-token', [NotificationController::class, 'storeToken']);
    Route::delete('fcm-token', [NotificationController::class, 'removeToken']);
});
