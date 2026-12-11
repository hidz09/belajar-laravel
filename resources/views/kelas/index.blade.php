<x-layout judul="Program Kelas">
    <h1>Program Kelas</h1>
    <p>Pilih kelas untuk mulai belajar.</p>

    <form method="GET" action="{{ route('kelas.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-sm-4">
            <label for="kategori" class="form-label">Filter kategori</label>
            <select class="form-select" name="kategori" id="kategori">
                <option value="">Semua kategori</option>
                @foreach (['web' => 'Web', 'desain' => 'Desain', 'data' => 'Data', 'mobile' => 'Mobile'] as $nilai => $nama)
                    <option value="{{ $nilai }}" @selected($kategori === $nilai)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary" type="submit">Terapkan</button></div>
        @if ($kategori)
            <div class="col-auto"><a class="btn btn-outline-secondary" href="{{ route('kelas.index') }}">Hapus filter</a></div>
        @endif
    </form>

    <div class="row g-3">
        @forelse ($daftarKelas as $kelas)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge text-bg-primary mb-2">{{ ucfirst($kelas['kategori']) }}</span>
                        <h2 class="h5">{{ $kelas['nama'] }}</h2>
                        <p>{{ $kelas['deskripsi'] }}</p>
                        <p class="text-secondary">Durasi: {{ $kelas['durasi'] }}</p>
                        <a href="{{ route('kelas.show', ['slug' => $kelas['slug']]) }}">Lihat detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Kelas untuk kategori ini belum tersedia.</p>
        @endforelse
    </div>
</x-layout>
