<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use DomainException;

class RegistrationService
{
    
    public function registerTeam(Tournament $tournament, Team $team): Registration
    {
        // 1. Verificar se o torneio está aberto para inscrições
        if (!$tournament->isOpen()) {
            throw new DomainException('Este torneio não está aberto para inscrições.');
        }

        // 2. Verificar se o torneio já atingiu o limite máx de equipes cadastradas
        if ($tournament->availableSlots() <= 0) {
            throw new DomainException('O torneio já atingiu o limite máximo de equipes.');
        }

        $alreadyRegistered = Registration::where('tournament_id', $tournament->id)
            ->where('team_id', $team->id)
            ->exists();

        // 3. Verficar se a equipe já está cadastrada neste torneio
        if ($alreadyRegistered) {
            throw new DomainException('Esta equipe já está inscrita neste torneio.');
        }

        return Registration::create([
            'tournament_id' => $tournament->id,
            'team_id'       => $team->id,
            'status'        => 'confirmada',
        ]);
    }    
}
