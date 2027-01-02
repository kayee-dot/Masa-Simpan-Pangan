<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilPetaniController extends Controller
{
    // Menampilkan daftar profil petani
    public function index()
    {
        return view('profil_petani.profil');
    }

    // Menampilkan halaman tambah profil
    public function create()
    {
        return view('profil_petani.tambah');
    }

    // Menampilkan halaman edit profil
    public function edit($id)
    {
        return view('profil_petani.edit', compact('id'));
    }

    // Menampilkan detail profil
    public function show($id)
    {
        return view('profil_petani.detail', compact('id'));
    }
}