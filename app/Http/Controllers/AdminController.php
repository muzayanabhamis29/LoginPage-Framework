<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        if (session('role') != 'admin') return redirect('/');
        $data = session('anggota', []);
        return view('admin.index', compact('data'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $anggota = session('anggota', []);
        $anggota[] = $request->only('nama','nim','email');
        session(['anggota' => $anggota]);
        return redirect('/admin');
    }

    public function edit($id)
    {
        $data = session('anggota')[$id];
        return view('admin.edit', compact('data','id'));
    }

    public function update(Request $request, $id)
    {
        $anggota = session('anggota');
        $anggota[$id] = $request->only('nama','nim','email');
        session(['anggota'=>$anggota]);
        return redirect('/admin');
    }

    public function delete($id)
    {
        $anggota = session('anggota');
        unset($anggota[$id]);
        session(['anggota'=>$anggota]);
        return redirect('/admin');
    }
}