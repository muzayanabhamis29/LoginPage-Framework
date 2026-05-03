<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AnggotaController extends Controller
{
    public function profil()
    {
        $data = json_decode(Cookie::get('anggota'), true);
        if (!$data) return redirect('/');
        return view('anggota.profil', compact('data'));
    }

    public function update(Request $request)
    {
        Cookie::queue('anggota', json_encode([
            'nama'=>$request->nama,
            'nim'=>$request->nim
        ]), 60);

        return redirect('/profil');
    }
}