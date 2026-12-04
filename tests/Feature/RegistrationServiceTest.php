<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Services\RegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function testRegisterTeam(): void
    {
        $organizer = User::factory()->organizer()->create();
        $captain = User::factory()->captain()->create();

        $tournament = Tournament::create([
            'title' => 'Wild Rounds',
            'game' => 'Wild Rift',
            'format' => '5v5',
            'max_teams' => 16,
            'entry_fee' => 60,
            'status' => 'aberto',
            'organizer_id' => $organizer->id,
        ]);

        $team = Team::create([
            'name' => 'Time A',
            'tag' => 'TA',
            'captain_id' => $captain->id,
        ]);

        $result = (new RegistrationService())->registerTeam($tournament, $team);

        $this->assertInstanceOf(Registration::class, $result);
    }
}
