<?php
namespace App\Http\Controllers;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Services\RegistrationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
class RegistrationController extends Controller
{
    public function store(
        Request $request,
        Tournament $tournament,
        RegistrationService $registrationService
    ): RedirectResponse {
        $validated = $request->validate([
            'team_id' => ['required', 'exists:teams,id'],
        ]);
        $team = Team::findOrFail($validated['team_id']);
        try {
            $registrationService->registerTeam($tournament, $team);
        } catch (DomainException $e) {
            return back()->withErrors(['registration' => $e->getMessage()]);
        }
        return back()->with('success', 'Equipe inscrita no torneio com sucesso.');
    }
    public function destroy(Registration $registration): RedirectResponse
    {
        if (! $registration->tournament->isOpen()) {
            return back()->withErrors(['registration' => 'Não é possível cancelar inscrição após o início do torneio.']);
        }
        $registration->delete();
        return back()->with('success', 'Inscrição cancelada.');
    }
}