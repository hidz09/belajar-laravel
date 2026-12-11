<x-layout judul="Beranda">
    <section class="bg-primary text-white rounded-3 p-5 mb-5">
        <p class="text-uppercase mb-2">Belajar teknologi bersama</p>
        <h1 class="display-5 fw-bold">Mulai perjalanan coding-mu di Udacoding Academy</h1>
        <p class="lead">Belajar langkah demi langkah dengan kelas yang dirancang untuk pemula.</p>
        <a class="btn btn-light" href="{{ route('kelas.index') }}">Lihat Kelas</a>
    </section>

    <section class="mb-5">
        <h2 class="h3 mb-3">Kenapa belajar di sini?</h2>
        <div class="row g-3">
            <div class="col-md-4"><div class="card h-100"><div class="card-body"><h3 class="h5">Materi bertahap</h3><p class="mb-0">Belajar dari dasar dengan materi yang mudah diikuti.</p></div></div></div>
            <div class="col-md-4"><div class="card h-100"><div class="card-body"><h3 class="h5">Banyak praktik</h3><p class="mb-0">Coba langsung materi melalui latihan dan proyek kecil.</p></div></div></div>
            <div class="col-md-4"><div class="card h-100"><div class="card-body"><h3 class="h5">Pilihan bidang</h3><p class="mb-0">Pilih kelas web, desain, data, atau aplikasi mobile.</p></div></div></div>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="h3 mb-3">Kelas unggulan</h2>
        <div class="row g-3">
            @foreach ($kelasUnggulan as $kelas)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge text-bg-primary mb-2">{{ ucfirst($kelas['kategori']) }}</span>
                            <h3 class="h5">{{ $kelas['nama'] }}</h3>
                            <p>{{ $kelas['deskripsi'] }}</p>
                            <a href="{{ route('kelas.show', ['slug' => $kelas['slug']]) }}">Lihat detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="text-center bg-white border rounded-3 p-4">
        <h2 class="h3">Siap mulai belajar?</h2>
        <p>Pilih kelas yang sesuai dengan minatmu.</p>
        <a class="btn btn-primary" href="{{ route('kelas.index') }}">Jelajahi Semua Kelas</a>
    </section>
</x-layout>
