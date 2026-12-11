# Installisasi Laravel

Proyek latihan Laravel 13 (PHP 8.3).

## Cara Menjalankan
1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan migrate``
5. `php artisan serve`

## 1. Konsep MVC dan Alur Request

**MVC** adalah pola yang memisahkan aplikasi jadi tiga bagian:
- **Model**: urusan data dan database (di Laravel pakai Eloquent). Contoh: `User`, `Post`.
- **View**: tampilan yang dilihat pengguna (file Blade, `.blade.php`).
- **Controller**: penghubung. Menerima request, meminta data ke Model, lalu mengirimnya ke View.

**Alur request:**
```a
Browser -> public/index.php -> routes/web.php -> Controller -> (Model/Database) -> View -> Response ke browser
```
1. Pengguna membuka URL, mis. `/produk`.
2. Request masuk lewat `public/index.php` (pintu masuk semua request).
3. Laravel mencocokkan URL dengan daftar di `routes/web.php`.
4. Route menunjuk ke method di Controller.
5. Controller mengambil data (lewat Model kalau perlu).
6. Data dikirim ke View, View di-render jadi HTML.
7. HTML dikirim balik ke browser.

Contoh singkat:
```php
// routes/web.php
Route::get('/produk', [ProdukController::class, 'index']);

// app/Http/Controllers/ProdukController.php
public function index() {
    $data = ['Laptop', 'Mouse'];
    return view('produk.index', compact('data'));
}
```

## 2. Fungsi Folder

| Folder | Fungsi |
|---|---|
| `app/` | Kode inti aplikasi: Models, Controllers, Middleware, dll. |
| `routes/` | Definisi URL. `web.php` untuk halaman web, `console.php` untuk perintah artisan buatan sendiri. (`api.php` ada setelah menjalankan `php artisan install:api`) |
| `resources/views/` | File tampilan (Blade). Juga ada `resources/css` dan `resources/js` untuk aset mentah. |
| `public/` | Satu-satunya folder yang boleh diakses publik. Berisi `index.php`, gambar, CSS/JS hasil build. |
| `config/` | File konfigurasi (database, mail, cache, dll.). |
| `database/` | Migration (struktur tabel), seeder (data awal), factory (data dummy), dan file SQLite. |
| `storage/` | File yang dihasilkan aplikasi: log, cache, session, file upload. Harus bisa ditulis oleh server. |

## 3. File .env

`.env` menyimpan konfigurasi yang berbeda-beda tiap lingkungan (lokal, staging, production): nama aplikasi, `APP_KEY`, kredensial database, API key, setting email, dll. Laravel membacanya lewat `config/`.

**Kenapa tidak boleh di-push ke GitHub:**
- Isinya data rahasia (password database, API key, `APP_KEY`). Kalau bocor, orang lain bisa mengakses database atau layanan pihak ketiga kita, dan data terenkripsi bisa dibongkar.
- Riwayat Git tidak bisa dihapus dengan mudah. Rahasia yang sudah ter-commit tetap ada di history.
- Tiap developer/server butuh nilai yang berbeda.

Makanya `.env` sudah masuk `.gitignore`. Yang di-push adalah `.env.example` (template tanpa nilai rahasia). Kalau terlanjur ter-push, ganti semua password/key yang bocor.

## 4. 10 Perintah Artisan yang Dipakai

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server lokal |
| `php artisan key:generate` | Membuat APP_KEY di .env |
| `php artisan make:controller NamaController` | Membuat controller |
| `php artisan make:model Nama -m` | Membuat model + file migration |
| `php artisan make:migration create_x_table` | Membuat migration |
| `php artisan migrate` | Menjalankan migration ke database |
| `php artisan migrate:rollback` | Membatalkan migration terakhir |
| `php artisan route:list` | Melihat semua route |
| `php artisan make:seeder NamaSeeder` | Membuat seeder |
| `php artisan config:clear` | Membersihkan cache konfigurasi |

(Cadangan: `php artisan tinker`, `php artisan make:request`, `php artisan list`, `php artisan db:seed`)