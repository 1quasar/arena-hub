<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')
                ->constrained('tournaments')
                ->cascadeOnDelete();
            $table->foreignId('team_a_id')
                ->constrained('teams')
                ->cascadeOnDelete();
            $table->foreignId('team_b_id')
                ->constrained('teams')
                ->cascadeOnDelete();
            $table->integer('score_a')->default(0);
            $table->integer('score_b')->default(0);
            $table->foreignId('winner_team_id')->nullable()
                ->constrained('teams')
                ->cascadeOnDelete();
            $table->string('status')->default('agendada');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
