<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateMatchRequest;
use App\Models\GameMatch;
use App\Models\MatchInvitation;
use App\Models\MatchParticipant;
use App\Models\MatchScore;
use App\Models\Room;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function show(int $id): JsonResponse
    {
        $match = GameMatch::with([
                'playground',
                'category',
                'duration',
                'playerCount',
                'creator',
                'room',
                'teams.participants.user',
                'scores',
            ])
            ->findOrFail($id);

        return response()->json($this->formatMatch($match, auth()->user()));
    }

    public function publicMatches(Request $request): JsonResponse
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $page = $request->query('page', 1);

        $matches = GameMatch::with(['playground', 'category', 'duration', 'playerCount', 'teams.participants.user', 'room'])
            ->where('type', 'public')
            ->where('status', 'pending')
            ->where('start_at', '>', now())
            ->selectRaw('matches.*, 
                (6371 * acos(cos(radians(?)) * cos(radians(playgrounds.latitude)) * cos(radians(playgrounds.longitude) - radians(?)) + sin(radians(?)) * sin(radians(playgrounds.latitude)))) AS distance',
                [$request->latitude, $request->longitude, $request->latitude]
            )
            ->join('playgrounds', 'playgrounds.id', '=', 'matches.playground_id')
            ->orderBy('distance')
            ->paginate(10, ['*'], 'page', $page);

        return response()->json([
            'matches' => [
                'data'          => $matches->map(fn ($m) => $this->formatMatch($m, auth()->user())),
                'next_page_url' => $matches->nextPageUrl(),
            ],
        ]);
    }

    public function store(CreateMatchRequest $request): JsonResponse
    {
        $room  = Room::create();
        $match = GameMatch::create([
            ...$request->validated(),
            'creator_id' => auth()->id(),
            'room_id'    => $room->id,
        ]);

        // Create Team A and Team B
        $teamA = Team::create(['match_id' => $match->id, 'name' => 'Team A']);
        $teamB = Team::create(['match_id' => $match->id, 'name' => 'Team B']);

        // Creator joins Team A at position 0
        MatchParticipant::create([
            'match_id' => $match->id,
            'team_id'  => $teamA->id,
            'user_id'  => auth()->id(),
            'position' => 0,
            'confirmed' => true,
        ]);

        return response()->json(['success' => true, 'match' => $match->load(['teams', 'room'])], 201);
    }

    public function join(Request $request): JsonResponse
    {
        $request->validate([
            'match_id' => 'required|exists:matches,id',
            'team_id'  => 'required|exists:teams,id',
            'position' => 'required|integer|min:0',
        ]);

        $alreadyJoined = MatchParticipant::where('match_id', $request->match_id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyJoined) {
            return response()->json(['success' => false, 'message' => 'Already joined this match'], 422);
        }

        $participant = MatchParticipant::create([
            'match_id' => $request->match_id,
            'team_id'  => $request->team_id,
            'user_id'  => auth()->id(),
            'position' => $request->position,
            'confirmed' => true,
        ]);

        return response()->json(['success' => true, 'data' => $participant], 201);
    }

    public function invite(Request $request): JsonResponse
    {
        $request->validate([
            'match_id' => 'required|exists:matches,id',
            'team_id'  => 'required|exists:teams,id',
            'user_id'  => 'required|exists:users,id',
            'position' => 'required|integer|min:0',
        ]);

        $invitation = MatchInvitation::updateOrCreate(
            ['match_id' => $request->match_id, 'user_id' => $request->user_id],
            [
                'team_id'  => $request->team_id,
                'position' => $request->position,
                'status'   => 'pending',
            ]
        );

        return response()->json(['success' => true, 'data' => $invitation], 201);
    }

    public function cancelInvitation(Request $request, int $matchId): JsonResponse
    {
        MatchInvitation::where('match_id', $matchId)
            ->where('user_id', auth()->id())
            ->update(['status' => 'cancelled']);

        return response()->json(['success' => true, 'message' => 'Invitation cancelled'], 201);
    }

    public function cancelParticipation(Request $request, int $matchId): JsonResponse
    {
        $request->validate(['player' => 'sometimes|exists:users,id']);

        $userId = $request->player ?? auth()->id();

        MatchParticipant::where('match_id', $matchId)
            ->where('user_id', $userId)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Participation cancelled'], 201);
    }

    public function scorableMatches(Request $request): JsonResponse
    {
        $matches = GameMatch::with(['playground', 'category', 'teams.participants.user'])
            ->whereHas('participants', fn ($q) => $q->where('user_id', auth()->id()))
            ->where('status', 'completed')
            ->get();

        return response()->json(['success' => true, 'data' => ['data' => $matches]]);
    }

    public function addScore(Request $request): JsonResponse
    {
        $request->validate([
            'match_id' => 'required|exists:matches,id',
            'sets'     => 'required|array|min:1',
            'sets.*.set_number'   => 'required|integer',
            'sets.*.team_a_score' => 'required|integer|min:0',
            'sets.*.team_b_score' => 'required|integer|min:0',
        ]);

        foreach ($request->sets as $set) {
            MatchScore::updateOrCreate(
                ['match_id' => $request->match_id, 'set_number' => $set['set_number']],
                ['team_a_score' => $set['team_a_score'], 'team_b_score' => $set['team_b_score']]
            );
        }

        return response()->json(['success' => true, 'message' => 'Scores saved'], 201);
    }

    public function listPlayers(Request $request): JsonResponse
    {
        $search = $request->query('search');

        $players = User::when($search, fn ($q) =>
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
            )
            ->where('id', '!=', auth()->id())
            ->limit(30)
            ->get();

        return response()->json($players);
    }

    // ─── Helper ──────────────────────────────────────────────────────

    private function formatMatch(GameMatch $match, ?User $user): array
    {
        $data = $match->toArray();
        if ($user) {
            $data['isCreator']       = $match->creator_id === $user->id;
            $data['isParticipating'] = $match->participants->where('user_id', $user->id)->isNotEmpty();
            $data['isInvited']       = MatchInvitation::where('match_id', $match->id)
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->exists();
            $data['isChatJoined']    = $match->room
                ? $match->room->members->where('id', $user->id)->isNotEmpty()
                : false;
        }
        return $data;
    }
}
