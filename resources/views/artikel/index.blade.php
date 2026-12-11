<x-layout judul="Artikel">
    <h1>Artikel</h1>
    <p>Bacaan singkat seputar belajar teknologi.</p>

    <div class="row g-3">
        @foreach ($daftarArtikel as $artikel)
            <div class="col-md-6">
                <article class="card h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-2">{{ $artikel['tanggal'] }}</p>
                        <h2 class="h5">{{ $artikel['judul'] }}</h2>
                        <a href="{{ route('artikel.show', ['slug' => $artikel['slug']]) }}">Baca artikel</a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</x-layout>
