<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $dados = $request->validate([
            'nome'  => 'required|string',
            'senha' => 'required|string',
        ]);

        if (Auth::attempt(['nome' => $dados['nome'], 'password' => $dados['senha']])) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['nome' => 'Usuário ou senha inválidos.'])->onlyInput('nome');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
