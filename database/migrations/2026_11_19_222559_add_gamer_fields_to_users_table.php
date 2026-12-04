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
        Schema::table('users', function (Blueprint $table) {
            $table->string('gamertag')->nullable()
                ->unique()->after('name');
            $table->date('birth_date')->nullable()
                ->after('email');
            $table->string('role')->nullable()
                ->default('player')->after('password');
            $table->integer('ranking_points')->nullable()
                ->default(100)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['gamertag', 'birth_date', 'role', 'ranking_points']);
        });
    }
};
