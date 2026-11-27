<?php

namespace App\Http\Controllers;

use App\Support\MockUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.public.login', ['pageTitle' => 'Entrar']);
    }

    public function login(Request $request, MockUsers $users): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Autenticação fictícia: qualquer e-mail/senha não vazios entram.
        $user = $users->authenticate($data['email'], $data['password']);
        if (! $user) {
            return back()->withErrors(['global' => 'Informe e-mail e senha.'])->withInput();
        }

        $request->session()->put('user', $user);

        $redirect = $request->input('redirect') ?: url('/app');

        return redirect($redirect);
    }

    public function showRegister(): View
    {
        return view('pages.public.register', ['pageTitle' => 'Criar conta']);
    }

    public function register(Request $request, MockUsers $users): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $request->session()->put('user', $users->register($data['name'], $data['email']));

        return redirect(url('/app'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('user');

        return redirect()->route('login');
    }
}
