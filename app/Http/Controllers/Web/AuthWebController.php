<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthWebController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('panel');
        }

        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $request->session()->put('captcha_resultado', $num1 + $num2);

        return view('auth.login', compact('num1', 'num2'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'clave' => 'required|string',
            'captcha' => 'required|numeric',
        ]);

        if ((int) $request->input('captcha') !== (int) $request->session()->get('captcha_resultado')) {
            return back()->withErrors(['error' => 'CAPTCHA incorrecto. Inténtalo nuevamente.'])->withInput();
        }

        $credentials = [
            'name' => $request->input('usuario'),
            'password' => $request->input('clave'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('panel'));
        }

        return back()->withErrors(['error' => 'Usuario o contraseña incorrectos.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}