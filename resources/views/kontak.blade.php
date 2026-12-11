<x-layout judul="Kontak">
    <h1>Kontak</h1>
    <p>Kirim pertanyaan atau pesan untuk Udacoding Academy.</p>

    <form method="POST" action="{{ route('kontak.kirim') }}" class="col-lg-7">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}"
                   class="form-control @error('nama') is-invalid @enderror">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="pesan" class="form-label">Pesan</label>
            <textarea id="pesan" name="pesan" rows="5"
                      class="form-control @error('pesan') is-invalid @enderror">{{ old('pesan') }}</textarea>
            @error('pesan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary" type="submit">Kirim Pesan</button>
    </form>
</x-layout>
