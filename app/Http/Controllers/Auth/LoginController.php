<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants incorrects.']);
        }

        $user = Auth::user();

        if (! $user->actif || $user->bloque) {
            Auth::logout();
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Ce compte est bloque ou desactive.']);
        }

        if ($user->role !== 'administrateur') {
            Auth::logout();
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Acces reserve aux administrateurs IAM.']);
        }

        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
