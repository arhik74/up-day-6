<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'login'    => ['required', 'min:6', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,login'],
            'email'    => 'required|email|max:255',
            'phone'    => 'required|string|min:10|max:20',
            'password' => 'required|min:8',
        ], [
            'login.regex'  => 'Логин: только латинские буквы и цифры',
            'login.min'    => 'Логин: минимум 6 символов',
            'login.unique' => 'Такой логин уже занят',
            'password.min' => 'Пароль: минимум 8 символов',
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        Auth::login($user);

        return redirect()->route('cabinet')->with('success', 'Регистрация успешна');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login'    => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('cabinet');
        }

        return back()
            ->withErrors(['login' => 'Неверный логин или пароль'])
            ->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}