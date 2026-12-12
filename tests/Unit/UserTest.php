<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_est_admin_vrai_pour_un_administrateur(): void
    {
        $utilisateur = new User(['role' => 'Administrateur']);

        $this->assertTrue($utilisateur->estAdmin());
    }
}
