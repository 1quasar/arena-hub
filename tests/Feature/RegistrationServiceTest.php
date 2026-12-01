<?php

namespace Tests\Feature;

use App\Services\RegistrationService;
use Tests\TestCase;

class RegistrationServiceTest extends TestCase
{
    public function testRegisterTeam(): void
    {
        $service = new RegistrationService();

        // $cond1 = $service->isOpen(true);
        // $cond2 = $service->availableSlots(10);
        // $cond3 = $service->alreadyRegistered(false);

        $result = $service->registerTeam(1, 1);

        $this->assertTrue($result);
        $this->assertSame($result);
    }
}
