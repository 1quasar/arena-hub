<?php
namespace App\Http\Controllers;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
class TeamController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:80', 'unique:teams,name'],
            'tag' => ['required', 'string', 'min:2', 'max:5', 'unique:teams,tag'],
            'captain_id' => ['required', 'exists:users,id'],
        ]);
        Team::create([
            'name' => $validated['name'],
            'tag' => strtoupper($validated['tag']),
            'captain_id' => $validated['captain_id'],
        ]);
        return back()->with('success', 'Equipe cadastrada com sucesso.');
    }
}