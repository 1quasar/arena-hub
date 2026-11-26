set<?php

namespace App\Services;

use Carbon\Carbon;
use InvalidArgumentsException;

class TournamentRuleService
{
    // RN01 - Idade mínima competitiva
    public function isElegibleAge(string $birthDate, ?string $referenceDate = null): bool
    {
        $birth = Carbon::parse($birthDate);
        $reference = $referenceDate ? Carbon::parse($referenceDate) : Carbon::now();

        if ($birth->isAfter($reference)) {
            return false;
        }

        return $birth->diffYears($reference) >= 16;
    }

    // RN02 - Limite Rígido de Vagas
    public function calculatePrizeDistribution(float $entryFee, int $confirmedTeams): array
    {
        if ($entryFee < 0 || $confirmedTeams < 0) {
            throw new InvalidArgumentsException('Taxa de inscrição e quantidade de equipes não podem ser negativas.');
        }

        $grossTotal = round($entryFee * $confirmedTeams, 2);
        $platformFee = round($grossTotal * 0.10, 2);
        $netPrizePool = round($grossTotal - $platformFee, 2);
        // 1º colocado leva 70%
        $firstPlace = round($netPrizePool * 0.70, 2);
        // 2º colocado leva 30%
        $secondPlace = round($netPrizePool * 0.30, 2);

        return [
            'gross_total' => $grossTotal,
            'platform_fee' => $platformFee,
            'net_prize_pool' => $netPrizePool,
            'first_place' => $firstPlace,
            'second_place' => $secondPlace
        ];
    }


    public function calculateUpdateRanking(int $currentPoints, bool $won): int 
    {
        if ($won) {
            return $currentPoints + 25;
        }

        return max(0, $currentPoints - 10);
    }
}
