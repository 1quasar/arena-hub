<?php

namespace Test\Feature;

use Carbon;
use InvalidArgumentsException;

class TournamentRulesServiceTest extends TestCase
{
    public function isElegibleAge(string $birthDate, ?string $refencesDate = null): bool
    {
        $birth =Carbon::parse($birthDate);
    }
}