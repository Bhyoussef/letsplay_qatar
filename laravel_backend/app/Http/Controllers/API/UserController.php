<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user()->load([
            'favoriteCategories',
            'favoritePlaygrounds',
            'savedCards',
        ]);

        return response()->json(['success' => true, 'data' => $user]);
    }

    public function updateInfo(UpdateProfileRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(['success' => true, 'data' => $request->user()->fresh()]);
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate(['avatar' => 'required|image|max:5120']);

        $path = $request->file('avatar')->store('avatars', 'public');
        $request->user()->update(['avatar' => Storage::url($path)]);

        return response()->json(['success' => true, 'data' => $request->user()->fresh()]);
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Current password is incorrect'], 422);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['success' => true, 'message' => 'Password changed successfully']);
    }

    public function engagementCounts(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data'    => [
                'matches_count' => $user->participations()->count(),
                'friends_count' => 0, // Extend with a friends feature if needed
            ],
        ]);
    }

    public function sportsEngaged(Request $request): JsonResponse
    {
        $sports = $request->user()
            ->participations()
            ->with('match.category')
            ->get()
            ->pluck('match.category')
            ->unique('id')
            ->values();

        return response()->json(['success' => true, 'data' => ['sports' => ['data' => $sports]]]);
    }

    public function clubs(Request $request): JsonResponse
    {
        $clubs = $request->user()->favoritePlaygrounds()->get();

        return response()->json(['success' => true, 'data' => ['clubs' => ['data' => $clubs]]]);
    }

    public function frequentPlayers(Request $request): JsonResponse
    {
        $players = $request->user()->frequentPlayers();

        return response()->json(['success' => true, 'data' => ['frequent_players' => $players]]);
    }

    public function favCategories(Request $request): JsonResponse
    {
        $categories = $request->user()->favoriteCategories()->get();

        return response()->json(['success' => true, 'data' => ['data' => $categories]]);
    }

    public function updateFavCategories(Request $request): JsonResponse
    {
        $request->validate(['favorites' => 'array', 'favorites.*' => 'exists:categories,id']);

        $request->user()->favoriteCategories()->sync($request->favorites ?? []);

        return response()->json(['success' => true, 'message' => 'Favourite categories updated']);
    }
}
