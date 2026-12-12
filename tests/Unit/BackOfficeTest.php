<?php

namespace Tests\Unit;

use App\Http\Middleware\BackOffice;
use App\Models\User;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

class BackOfficeTest extends TestCase
{
    public function test_le_personnel_est_autorise(): void
    {
        $utilisateur = new User(['role' => 'Personnel']);
        $requete = Request::create('/');
        $requete->setUserResolver(fn () => $utilisateur);

        $reponse = (new BackOffice)->handle($requete, fn () => new Response('ok'));

        $this->assertSame('refuse', $reponse->getContent());
    }
}
