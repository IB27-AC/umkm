<?php

namespace App\Http\Controllers;

class KategoriController extends Controller
{
    //
    public function index()
    {
        return view('kategori');
    }

    public function admin()
    {
        $query = Kategori::all();

        return view('admin-kategori', compact('query'));
    }
}
