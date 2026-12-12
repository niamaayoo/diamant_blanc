<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $email = trim($request->input('email', ''));
        $password = $request->input('password', '');

        if ($email === '' || $password === '') {
            return back()->withInput(['email' => $email])
                ->with('login_error', 'Ce champ est obligatoire.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput(['email' => $email])
                ->with('login_error', 'Indiquez une adresse e-mail valide.');
        }

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return back()->withInput(['email' => $email])
                ->with('login_error', 'Adresse e-mail ou mot de passe incorrect.');
        }

        if ($user->statut === 'Suspendu') {
            return back()->withInput(['email' => $email])
                ->with('login_error', 'Votre compte est suspendu. Contactez le restaurant.');
        }

        Auth::login($user);

        $request->session()->regenerate();

        if ($user->role === 'Client') {
            return redirect()->intended('/');
        }

        return redirect()->intended(route('menu.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}