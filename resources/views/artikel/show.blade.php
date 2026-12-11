<x-layout judul="Detail Artikel">
    <a class="text-decoration-none" href="{{ route('artikel.index') }}">&larr; Kembali ke artikel</a>
    <article class="mt-3">
        <p class="text-secondary">{{ $artikel['tanggal'] }}</p>
        <h1>{{ $artikel['judul'] }}</h1>
        <p class="fs-5">{{ $artikel['isi'] }}</p>
    </article>
</x-layout>
