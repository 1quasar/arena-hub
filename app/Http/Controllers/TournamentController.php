<?php
namespace App\Http\Controllers;
use App\Models\Tournament;
use App\Services\TournamentRulesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class TournamentController extends Controller
{
    public function index(): View
    {
        $tournaments = Tournament::with('organizer')
            ->withCount('registrations')
            ->latest()
            ->get();
        return view('tournaments.index', compact('tournaments'));
    }
    public function create(): View
    {
        return view('tournaments.create');
    }
    public function store(Request $request): RedirectResponse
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
        return redirect()
            ->route('tournaments.show', $tournament)
            ->with('success', 'Torneio criado com sucesso.');
    }
    public function show(Tournament $tournament, TournamentRulesService $rulesService): View
    {
        $tournament->load(['organizer', 'registrations.team']);
        $confirmedCount = $tournament->registrations
            ->where('status', 'confirmada')
            $prizeDistribution = $rulesService->calculatePrizeDistribution(
            (float) $tournament->entry_fee,
            $confirmedCount
        );
        return view('tournaments.show', compact('tournament', 'prizeDistribution'));
    }
    public function updateStatus(Request $request, Tournament $tournament): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:aberto,em_andamento,finalizado,cancelado'],
        ]);
        $tournament->update([
            'status' => $validated['status'],
        ]);
        return back()->with('success', 'Status do torneio atualizado com sucesso.');
    }
}