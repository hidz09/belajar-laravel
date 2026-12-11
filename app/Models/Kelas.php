<?php

namespace App\Models;

class Kelas
{
    public static function all(): array
    {
        return [
            [
                'slug' => 'dasar-pemrograman-web',
                'nama' => 'Dasar Pemrograman Web',
                'kategori' => 'web',
                'durasi' => '4 minggu',
                'deskripsi' => 'Belajar HTML, CSS, dan dasar JavaScript untuk membuat halaman web.',
            ],
            [
                'slug' => 'laravel-untuk-pemula',
                'nama' => 'Laravel untuk Pemula',
                'kategori' => 'web',
                'durasi' => '6 minggu',
                'deskripsi' => 'Membuat aplikasi web sederhana dengan route, controller, dan Blade.',
            ],
            [
                'slug' => 'frontend-dengan-react',
                'nama' => 'Frontend dengan React',
                'kategori' => 'web',
                'durasi' => '6 minggu',
                'deskripsi' => 'Mengenal komponen dan cara membangun antarmuka dengan React.',
            ],
            [
                'slug' => 'dasar-ui-ux',
                'nama' => 'Dasar UI/UX',
                'kategori' => 'desain',
                'durasi' => '4 minggu',
                'deskripsi' => 'Mengenal prinsip desain dan membuat rancangan aplikasi sederhana.',
            ],
            [
                'slug' => 'desain-figma',
                'nama' => 'Desain Antarmuka dengan Figma',
                'kategori' => 'desain',
                'durasi' => '3 minggu',
                'deskripsi' => 'Berlatih membuat wireframe dan prototipe menggunakan Figma.',
            ],
            [
                'slug' => 'dasar-pemrograman-python',
                'nama' => 'Dasar Pemrograman Python',
                'kategori' => 'data',
                'durasi' => '5 minggu',
                'deskripsi' => 'Memahami variabel, kondisi, perulangan, dan fungsi dengan Python.',
            ],
            [
                'slug' => 'olah-data-dengan-python',
                'nama' => 'Olah Data dengan Python',
                'kategori' => 'data',
                'durasi' => '5 minggu',
                'deskripsi' => 'Mengenal cara merapikan dan membaca data sederhana dengan Python.',
            ],
            [
                'slug' => 'dasar-aplikasi-mobile',
                'nama' => 'Dasar Aplikasi Mobile',
                'kategori' => 'mobile',
                'durasi' => '6 minggu',
                'deskripsi' => 'Mempelajari langkah awal membuat tampilan aplikasi mobile.',
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $kelas) {
            if ($kelas['slug'] === $slug) {
                return $kelas;
            }
        }

        return null;
    }
}
