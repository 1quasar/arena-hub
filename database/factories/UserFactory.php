<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => 'organizer',
            'gamertag' => null,
            'birth_date' => null,
            'ranking_points' => null,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Configure user as an organizer (no player-only fields).
     */
    public function organizer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'organizer',
            'gamertag' => null,
            'birth_date' => null,
            'ranking_points' => null,
        ]);
    }

    /**
     * Configure user as a player with required player fields.
     */
    public function player(array $overrides = []): static
    {
        return $this->state(fn (array $attributes) => array_merge([
            'role' => 'player',
            'gamertag' => fake()->unique()->userName(),
            'birth_date' => fake()->date('Y-m-d', '-16 years'),
            'ranking_points' => 100,
        ], $overrides));
    }

    /**
     * Configure user as a player with required captain fields.
     */
    public function captain(array $overrides = []): static
    {
        return $this->player(array_merge([
        'role' => 'captain',
    ], $overrides));
    }
}
