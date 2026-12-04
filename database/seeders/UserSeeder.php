<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->organizer()->create([
            'name' => 'Fernando',
            'email' => 'fernando.org@arenahub.test',
        ]);

        User::factory()->player()->create();

        User::factory()->player([
            'name' => 'Lucas',
            'gamertag' => '1quasar_pro',
            'ranking_points' => 100,
        ])->create();

        User::factory()->captain()->create();
    }
}
