<?php

namespace App\Models;

class Artikel
{
    public static function all(): array
    {
        return [
            [
                'slug' => 'mulai-belajar-programming',
                'judul' => 'Mulai Belajar Programming dari Mana?',
                'tanggal' => '10 Desember 2026',
                'isi' => 'Mulailah dari tujuan kecil, pilih satu bahasa pemrograman, lalu berlatih secara rutin. Tidak perlu menguasai semuanya sekaligus. Buat proyek sederhana agar materi yang dipelajari lebih mudah dipahami.',
            ],
            [
                'slug' => 'mengenal-html-css',
                'judul' => 'Mengenal HTML dan CSS untuk Pemula',
                'tanggal' => '8 Desember 2026',
                'isi' => 'HTML membantu menyusun isi halaman, sedangkan CSS mengatur tampilannya. Keduanya menjadi dasar yang baik sebelum mencoba membuat website sendiri.',
            ],
            [
                'slug' => 'belajar-laravel',
                'judul' => 'Apa yang Bisa Dibuat dengan Laravel?',
                'tanggal' => '5 Desember 2026',
                'isi' => 'Laravel adalah framework PHP yang membantu menyusun aplikasi web. Kita bisa mulai dengan route, controller, dan Blade sebelum mempelajari bagian yang lebih lanjut.',
            ],
            [
                'slug' => 'tips-belajar-konsisten',
                'judul' => 'Tips Belajar Coding dengan Konsisten',
                'tanggal' => '2 Desember 2026',
                'isi' => 'Tentukan waktu belajar yang realistis dan buat target kecil. Mencatat hal yang sudah dipahami dan mencoba ulang contoh kode juga membantu proses belajar.',
            ],
            [
                'slug' => 'membuat-portofolio-pemula',
                'judul' => 'Membuat Portofolio Pertama',
                'tanggal' => '1 Desember 2026',
                'isi' => 'Portofolio dapat dimulai dari proyek latihan sederhana. Jelaskan tujuan proyek, teknologi yang digunakan, dan bagian yang kamu kerjakan.',
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $artikel) {
            if ($artikel['slug'] === $slug) {
                return $artikel;
            }
        }

        return null;
    }
}
