<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    public function loginForm()
    {
        return view('student.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

if (Auth::guard('student')->attempt($credentials)) {

if (Auth::guard('student')->user()->role !== 'student') {
Auth::guard('student')->logout();

                return back()->withErrors([
                    'email' => 'Доступ запрещен',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'email' => 'Неверный логин или пароль',
        ]);
    }

    public function logout(Request $request)
    {
Auth::guard('student')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/student/login');
    }
}
