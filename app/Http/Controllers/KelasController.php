<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $daftarKelas = Kelas::all();

        if ($kategori) {
            $daftarKelas = array_filter(
                $daftarKelas,
                fn (array $kelas) => $kelas['kategori'] === $kategori
            );
        }

        return view('kelas.index', compact('daftarKelas', 'kategori'));
    }

    public function show(string $slug)
    {
        $kelas = Kelas::find($slug);
        abort_if($kelas === null, 404);

        return view('kelas.show', compact('kelas'));
    }
}
