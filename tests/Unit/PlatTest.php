<?php

namespace Tests\Unit;

use App\Models\Plat;
use PHPUnit\Framework\TestCase;

class PlatTest extends TestCase
{
    public function test_prix_formate_entier(): void
    {
        $plat = new Plat(['prix' => 85]);

        $this->assertSame('90 DH', $plat->prix_formate);
    }
}
