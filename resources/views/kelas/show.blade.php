<x-layout judul="Detail Kelas">
    <a class="text-decoration-none" href="{{ route('kelas.index') }}">&larr; Kembali ke kelas</a>
    <div class="card mt-3">
        <div class="card-body">
            <span class="badge text-bg-primary mb-2">{{ ucfirst($kelas['kategori']) }}</span>
            <h1>{{ $kelas['nama'] }}</h1>
            <p>{{ $kelas['deskripsi'] }}</p>
            <p><strong>Durasi:</strong> {{ $kelas['durasi'] }}</p>
            <a class="btn btn-primary" href="{{ route('kontak') }}">Tanya tentang kelas</a>
        </div>
    </div>
</x-layout>
