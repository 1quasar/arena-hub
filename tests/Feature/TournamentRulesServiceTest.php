<?php

namespace Tests\Feature;

use App\Services\TournamentRuleService;
use Tests\TestCase;

class TournamentRulesServiceTest extends TestCase
{
    public function testIsElegibleAge(): void
    {
        $service = new TournamentRuleService();
        $result = $service->isElegibleAge(
            '2009-05-23',
            '2026-07-20'
        );

        $this->assertTrue($result);
    }

    public function testCalculatePrizeDistribution(): void
    {
        $service = new TournamentRuleService();
        $result = $service->calculatePrizeDistribution(100, 10);

        $this->assertEquals(1000, $result['gross_total']);
        $this->assertEquals(100, $result['platform_fee']);
        $this->assertEquals(900, $result['net_prize_pool']);
        $this->assertEquals(630, $result['first_place']);
        $this->assertEquals(270, $result['second_place']);

    }

    public function testCalculateUpdateRanking(): void
    {
        $service = new TournamentRuleService();

        $this->assertEquals(
            125, $service->calculateUpdateRanking(100, true)
        );

        $this->assertEquals(
            90, $service->calculateUpdateRanking(100, false)
        );
    }
}
