<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private function dataProduk(): array
    {
        return [
            ['id' => 1, 'nama' => 'Laptop',  'harga' => 8500000, 'stok' => 5],
            ['id' => 2, 'nama' => 'Mouse',   'harga' => 150000,  'stok' => 0],
            ['id' => 3, 'nama' => 'Monitor', 'harga' => 2300000, 'stok' => 12],
        ];
    }

    private function cari(int $id): array
    {
        $produk = collect($this->dataProduk())->firstWhere('id', $id);
        abort_if(!$produk, 404); // memicu halaman 404 kustom
        return $produk;
    }

    public function index()
    {
        $judul = 'Daftar Produk';
        $produk = $this->dataProduk();
        return view('produk.index', compact('judul', 'produk'));
    }

    public function create()
    {
        $judul = 'Tambah Produk';
        return view('produk.create', compact('judul'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|min:3',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
        ]);

        return redirect()->route('produk.index')
            ->with('sukses', 'Produk "' . $request->nama . '" berhasil ditambahkan (simulasi).');
    }

    public function show(int $produk)
    {
        $judul = 'Detail Produk';
        $item = $this->cari($produk);
        return view('produk.show', compact('judul', 'item'));
    }

    public function edit(int $produk)
    {
        $judul = 'Edit Produk';
        $item = $this->cari($produk);
        return view('produk.edit', compact('judul', 'item'));
    }

    public function update(Request $request, int $produk)
    {
        $request->validate([
            'nama'  => 'required|min:3',
            'harga' => 'required|numeric|min:0',
            'stok'  => 'required|integer|min:0',
        ]);

        return redirect()->route('produk.show', $produk)
            ->with('sukses', 'Produk berhasil diperbarui (simulasi).');
    }

    public function destroy(int $produk)
    {
        $this->cari($produk);
        return redirect()->route('produk.index')
            ->with('sukses', 'Produk berhasil dihapus (simulasi).');
    }
}