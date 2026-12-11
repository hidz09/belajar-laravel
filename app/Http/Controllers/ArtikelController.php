<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        $daftarArtikel = Artikel::all();

        return view('artikel.index', compact('daftarArtikel'));
    }

    public function show(string $slug)
    {
        $artikel = Artikel::find($slug);
        abort_if($artikel === null, 404);

        return view('artikel.show', compact('artikel'));
    }
}
