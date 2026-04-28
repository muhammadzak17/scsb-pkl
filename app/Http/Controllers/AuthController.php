<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // halaman login
    public function login()
    {
        return view('auth.login');
    }

    // proses login sederhana
    public function loginProcess(Request $request)
    {
        $user = 'notarismadep';
        $pass = '12345';

        if ($request->username == $user && $request->password == $pass) {
            session(['login' => true]);
            return redirect('/admin');
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    // logout
    public function logout()
    {
        session()->forget('login');
        return redirect('/login');
    }
}