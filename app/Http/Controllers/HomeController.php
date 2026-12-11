<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $kelasUnggulan = array_slice(Kelas::all(), 0, 3);

        return view('home', compact('kelasUnggulan'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function kirimKontak(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|min:3',
            'email' => 'required|email',
            'pesan' => 'required|min:10',
        ]);

        return redirect()->route('kontak')
            ->with('sukses', "Terima kasih {$data['nama']}, pesan kamu sudah diterima!");
    }

    public function salam(string $nama)
    {
        $judul = 'Salam';

        return view('salam', compact('judul', 'nama'));
    }

    public function sapa(string $nama = 'Tamu')
    {
        $judul = 'Sapa';

        return view('salam', compact('judul', 'nama'));
    }

    public function dashboard()
    {
        $judul = 'Dashboard Admin';
        $statistik = ['Pengunjung' => 1250, 'Pesanan' => 87, 'Produk' => 24];

        return view('admin.dashboard', compact('judul', 'statistik'));
    }

    public function laporan()
    {
        return view('admin.dashboard', [
            'judul' => 'Laporan',
            'statistik' => [],
        ]);
    }
}
