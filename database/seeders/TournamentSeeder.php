<?php

namespace Database\Seeders;

// use App\Models\Tournament;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TournamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tournaments')->insert([
            'title' => 'Valorant Champions Tour',
            'game' => 'Valorant',
            'format' => '5v5',
            'max_teams' => 16,
            'entry_fee' => 100,
            'organizer_id' => 3
        ]);

        DB::table('tournaments')->insert([
            'title' => 'League of Legends Worlds Championship',
            'game' => 'League of Legends',
            'format' => '5v5',
            'max_teams' => 19,
            'entry_fee' => 110,
            'organizer_id' => 1
        ]);

        DB::table('tournaments')->insert([
            'title' => 'Counter-Strike Major',
            'game' => 'Counter Strike 2',
            'format' => '5v5',
            'max_teams' => 32,
            'entry_fee' => 120,
            'organizer_id' => 2
        ]);
    }
}
