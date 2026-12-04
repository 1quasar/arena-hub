<?php

namespace App\Models;

use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'game', 'format', 'max_teams', 'entry_fee', 'status', 'organizer_id'])]
class Tournament extends Model
{
    protected function casts(): array
    {
        return [
            'max_teams' => 'integer',
            'entry_fee' => 'decimal:2',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(GameMatch::class);
    }

    public function isOpen(): bool
    {
        return $this->status === 'aberto';
    }

    public function availableSlots(): int
    {
        $confirmedCount = $this->registrations()
            ->where('status', 'confirmada')
            ->count();

        return max(0, $this->max_teams - $confirmedCount);
    }
}
