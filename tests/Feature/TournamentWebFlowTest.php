<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentWebFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_vitrine_e_criacao_de_torneio(): void
    {
        $organizer = User::factory()->organizer()->create();

        $this->get('/torneios')
            ->assertStatus(200);

        $payload = [
            'title' => 'Copa Arena Hub',
            'game' => 'Valorant',
            'format' => '5v5',
            'max_teams' => 8,
            'entry_fee' => 50.00,
            'organizer_id' => $organizer->id,
        ];

        $response = $this->post('/torneios', $payload);

        $response->assertRedirect();

        $this->assertDatabaseHas('tournaments', [
            'title' => 'Copa Arena Hub',
            'game' => 'Valorant',
            'format' => '5v5',
            'max_teams' => 8,
            'organizer_id' => $organizer->id,
            'status' => 'aberto',
        ]);
    }

    public function test_validacao_de_campos_obrigatorios_na_criacao(): void
    {
        $organizer = User::factory()->organizer()->create();

        $response = $this->post('/torneios', [
            'title' => 'abc',
            'game' => 'Valorant',
            'format' => '10v10',
            'max_teams' => 8,
            'entry_fee' => 50.00,
            'organizer_id' => $organizer->id,
        ]);

        $response->assertSessionHasErrors(['title', 'format']);
    }

    public function test_inscricao_e_exibicao_da_premiacao_rn05(): void
    {
        $organizer = User::factory()->organizer()->create();
        $captain = User::factory()->captain()->create();

        $tournament = Tournament::create([
            'title' => 'Torneio Premiado',
            'game' => 'Valorant',
            'format' => '5v5',
            'max_teams' => 4,
            'entry_fee' => 100.00,
            'status' => 'aberto',
            'organizer_id' => $organizer->id,
        ]);

        $team = Team::create([
            'name' => 'Equipe Quasar',
            'tag' => 'QSR',
            'captain_id' => $captain->id,
        ]);

        $this->post("/torneios/{$tournament->id}/inscricoes", [
            'team_id' => $team->id,
        ])->assertRedirect();

        $this->get("/torneios/{$tournament->id}")
            ->assertStatus(200)
            ->assertSee('Equipe Quasar')
            ->assertSee('90,00')
            ->assertSee('63,00')
            ->assertSee('27,00');
    }

    public function test_bloqueio_de_cancelamento_apos_inicio_do_torneio_rn04(): void
    {
        $organizer = User::factory()->organizer()->create();
        $captain = User::factory()->captain()->create();

        $tournament = Tournament::create([
            'title' => 'Torneio em Andamento',
            'game' => 'Valorant',
            'format' => '5v5',
            'max_teams' => 8,
            'entry_fee' => 50.00,
            'status' => 'aberto',
            'organizer_id' => $organizer->id,
        ]);

        $team = Team::create([
            'name' => 'Equipe Bloqueada',
            'tag' => 'BLQ',
            'captain_id' => $captain->id,
        ]);

        $registration = Registration::create([
            'tournament_id' => $tournament->id,
            'team_id' => $team->id,
            'status' => 'confirmada',
        ]);

        $tournament->update(['status' => 'em_andamento']);

        $response = $this->delete("/inscricoes/{$registration->id}");

        $response->assertSessionHasErrors();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'tournament_id' => $tournament->id,
            'team_id' => $team->id,
        ]);
    }
}
