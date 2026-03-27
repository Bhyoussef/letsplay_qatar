<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Playground;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaygroundController extends Controller
{
    public function listByCategory(Request $request): JsonResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type'        => 'required|string',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
        ]);

        $playgrounds = Playground::whereHas('categories', fn ($q) =>
                $q->where('categories.id', $request->category_id)
            )
            ->with(['categories', 'tags', 'workingShifts'])
            ->where('status', 'active')
            ->selectRaw('playgrounds.*, 
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$request->latitude, $request->longitude, $request->latitude]
            )
            ->orderBy('distance')
            ->get();

        return response()->json($playgrounds);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'type'      => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $playground = Playground::with(['categories', 'tags', 'workingShifts'])
            ->selectRaw('playgrounds.*, 
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$request->latitude, $request->longitude, $request->latitude]
            )
            ->findOrFail($id);

        return response()->json($playground);
    }

    public function toggleFavourite(Request $request, int $id): JsonResponse
    {
        $request->validate(['favorite' => 'required|boolean']);

        $playground = Playground::findOrFail($id);

        if ($request->favorite) {
            $request->user()->favoritePlaygrounds()->syncWithoutDetaching([$id]);
        } else {
            $request->user()->favoritePlaygrounds()->detach($id);
        }

        return response()->json(['success' => true, 'message' => 'Favourite updated']);
    }

    public function listFavourites(Request $request): JsonResponse
    {
        $playgrounds = $request->user()->favoritePlaygrounds()
            ->with(['categories', 'tags'])
            ->get();

        return response()->json($playgrounds);
    }

    public function checkAvailability(Request $request): JsonResponse
    {
        $request->validate([
            'start_at'      => 'required|date',
            'duration_id'   => 'required|exists:category_durations,id',
            'playground_id' => 'required|exists:playgrounds,id',
        ]);

        $playground = Playground::findOrFail($request->playground_id);

        // Check if there's an overlapping match at this playground
        $duration   = \App\Models\CategoryDuration::findOrFail($request->duration_id);
        $start      = \Carbon\Carbon::parse($request->start_at);
        $end        = $start->copy()->addMinutes($duration->duration);

        $conflict = \App\Models\GameMatch::where('playground_id', $request->playground_id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_at', [$start, $end])
                  ->orWhereBetween('end_at', [$start, $end]);
            })
            ->exists();

        if ($conflict) {
            return response()->json(['success' => false, 'message' => 'Slot not available'], 422);
        }

        return response()->json(['success' => true, 'playground' => $playground]);
    }
}
