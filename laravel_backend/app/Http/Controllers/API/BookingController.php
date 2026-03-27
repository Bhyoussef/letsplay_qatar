<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * GET /booking/{type}
     * type = 'upcoming' | 'past'
     */
    public function index(Request $request, string $type): JsonResponse
    {
        $query = Booking::where('user_id', auth()->id())
            ->with([
                'match.playground',
                'match.category',
                'match.duration',
                'match.playerCount',
            ]);

        if ($type === 'upcoming') {
            $query->whereHas('match', fn ($q) => $q->where('start_at', '>', now()));
        } else {
            $query->whereHas('match', fn ($q) => $q->where('start_at', '<=', now()));
        }

        $bookings = $query->latest()->get()->map(function (Booking $booking) {
            $match      = $booking->match;
            $playground = $match->playground;
            return [
                'id'              => $booking->id,
                'category'        => $match->category,
                'en_name'         => $playground->en_name,
                'ar_name'         => $playground->ar_name,
                'full_address'    => $playground->full_address,
                'start_date'      => $match->start_at,
                'end_date'        => $match->end_at,
                'max_player'      => $match->playerCount?->players_count * 2,
                'count'           => $match->participants()->count(),
                'expiration_time' => $booking->expiration_time,
                'duration'        => $match->duration?->duration,
                'latitude'        => $playground->latitude,
                'longitude'       => $playground->longitude,
            ];
        });

        return response()->json($bookings);
    }
}
