<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GameMatch;
use App\Models\Playground;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * POST /home  — Home screen data (nearby matches + playgrounds)
     */
    public function home(Request $request): JsonResponse
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $lat = $request->latitude;
        $lon = $request->longitude;

        $distanceSelect = '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance';

        $nearbyPlaygrounds = Playground::selectRaw("playgrounds.*, $distanceSelect", [$lat, $lon, $lat])
            ->where('status', 'active')
            ->with(['categories', 'tags'])
            ->orderBy('distance')
            ->limit(10)
            ->get();

        $publicMatches = GameMatch::with(['playground', 'category', 'teams.participants.user', 'room'])
            ->join('playgrounds', 'playgrounds.id', '=', 'matches.playground_id')
            ->selectRaw("matches.*, $distanceSelect", [$lat, $lon, $lat])
            ->where('matches.type', 'public')
            ->where('matches.status', 'pending')
            ->where('matches.start_at', '>', now())
            ->orderBy('distance')
            ->limit(10)
            ->get();

        $categories = Category::where('status', 1)->get();

        return response()->json([
            'success'    => true,
            'data' => [
                'categories' => $categories,
                'playgrounds' => $nearbyPlaygrounds,
                'matches'    => $publicMatches,
            ],
        ]);
    }

    /**
     * POST /home/search — Search matches or playgrounds
     * type: 'match' | 'playground'
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'search'     => 'required|string|min:2',
            'type'       => 'required|in:match,playground',
            'categories' => 'array',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
        ]);

        $term = $request->search;
        $lat  = $request->latitude;
        $lon  = $request->longitude;

        if ($request->type === 'playground') {
            $results = Playground::where(fn ($q) =>
                    $q->where('en_name', 'like', "%$term%")
                      ->orWhere('ar_name', 'like', "%$term%")
                      ->orWhere('full_address', 'like', "%$term%")
                )
                ->when($request->categories, fn ($q) =>
                    $q->whereHas('categories', fn ($q2) =>
                        $q2->whereIn('categories.id', $request->categories)
                    )
                )
                ->with(['categories', 'tags'])
                ->where('status', 'active')
                ->get();
        } else {
            $results = GameMatch::where('status', 'pending')
                ->where('start_at', '>', now())
                ->whereHas('playground', fn ($q) =>
                    $q->where('en_name', 'like', "%$term%")
                      ->orWhere('ar_name', 'like', "%$term%")
                )
                ->when($request->categories, fn ($q) =>
                    $q->whereIn('category_id', $request->categories)
                )
                ->with(['playground', 'category', 'teams.participants.user'])
                ->get();
        }

        return response()->json(['success' => true, 'data' => $results]);
    }
}
