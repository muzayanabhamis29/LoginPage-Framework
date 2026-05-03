<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // ADMIN (SESSION)
        if ($request->username == 'admin' && $request->password == 'admin123') {
            session(['role' => 'admin']);
            return redirect('/admin');
        }

        // ANGGOTA (COOKIE)
        if ($request->username == 'anggota' && $request->password == '123') {
            Cookie::queue('anggota', json_encode([
                'nama' => 'Anggota Baru',
                'nim' => '00000'
            ]), 60);

            return redirect('/profil');
        }

        return back()->with('error', 'Login gagal!');
    }

    public function logout()
    {
        session()->flush();
        Cookie::queue(Cookie::forget('anggota'));
        return redirect('/');
    }
}