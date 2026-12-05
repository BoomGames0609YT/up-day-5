<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Показ формы регистрации
    public function showRegister()
    {
        return view('auth.register');
    }

    // Обработка регистрации
    public function register(Request $request)
    {
        // Валидация полей
        $validated = $request->validate([
            'login' => 'required|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users',
            'password' => 'required|min:8',
            'fio' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ]);

        // Создаем пользователя
        User::create([
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'fio' => $validated['fio'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('login')->with('success', 'Регистрация успешна');
    }

    // Показ формы входа
    public function showLogin()
    {
        return view('auth.login');
    }

    // Обработка входа
    public function login(Request $request)
    {
        $credentials = [
            'login' => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль']);
    }

    // Выход
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }
}