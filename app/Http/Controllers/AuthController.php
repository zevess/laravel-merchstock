<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Interfaces\UserServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly UserServiceInterface $userService
    ) {}

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }


    public function register(RegisterRequest $request): RedirectResponse
    {
        $this->userService->register($request->validated());

        $request->session()->regenerate();

        return redirect()->route('products.index')->with('success', 'Добро пожаловать!');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (! $this->userService->attempt(
            $data['email'],
            $data['password'],
            $request->boolean('remember'),
        )) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('products.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->userService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken(); 

        return redirect()->route('products.index');
    }
}
