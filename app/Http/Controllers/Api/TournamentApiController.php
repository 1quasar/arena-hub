<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Tournament;
use App\Services\RegistrationService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TournamentApiController extends Controller
{
    public function index(): JsonResponse
    {
        $tournaments = Tournament::withCount('registrations')->latest()->get();
        return response()->json([
            'data' => $tournaments,
        ], 200);
    }
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'game' => ['required', 'string', 'max:60'],
            'format' => ['required', 'in:1v1,2v2,5v5'],
            'max_teams' => ['required', 'integer', 'min:2', 'max:64'],
            'entry_fee' => ['required', 'numeric', 'min:0'],
            'organizer_id' => ['required', 'exists:users,id'],
        ]);
        $tournament = Tournament::create([
            ...$validated,
            'status' => 'aberto',
        ]);
        return response()->json([
            'message' => 'Torneio criado com sucesso.',
            'data' => $tournament,
        ], 201);
    }
    public function register(
        Request $request,
        Tournament $tournament,
        RegistrationService $registrationService
    ): JsonResponse {
        $validated = $request->validate([
            'team_id' => ['required', 'exists:teams,id'],
        ]);
        $team = Team::findOrFail($validated['team_id']);
    
        try {
            $registration = $registrationService->registerTeam($tournament, $team);
        } catch (DomainException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'message' => 'Equipe inscrita no torneio com sucesso.',
            'data' => $registration,
        ], 201);
    }
}