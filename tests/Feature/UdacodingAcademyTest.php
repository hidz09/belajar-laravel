<?php

namespace Tests\Feature;

use Tests\TestCase;

class UdacodingAcademyTest extends TestCase
{
    public function test_home_page_shows_three_featured_classes(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mulai perjalanan coding-mu')
            ->assertSee('Dasar Pemrograman Web')
            ->assertSee('Laravel untuk Pemula')
            ->assertSee('Frontend dengan React');
    }

    public function test_classes_can_be_filtered_by_category(): void
    {
        $this->get(route('kelas.index', ['kategori' => 'web']))
            ->assertOk()
            ->assertSee('Dasar Pemrograman Web')
            ->assertDontSee('Dasar UI/UX');

        $this->get(route('kelas.index'))
            ->assertOk()
            ->assertSee('Dasar Pemrograman Web')
            ->assertSee('Laravel untuk Pemula')
            ->assertSee('Frontend dengan React')
            ->assertSee('Dasar UI/UX')
            ->assertSee('Dasar Aplikasi Mobile')
            ->assertSee('Desain Antarmuka dengan Figma')
            ->assertSee('Dasar Pemrograman Python')
            ->assertSee('Olah Data dengan Python');
    }

    public function test_about_page_marks_example_team_data(): void
    {
        $this->get(route('tentang'))
            ->assertOk()
            ->assertSee('Visi')
            ->assertSee('Misi')
            ->assertSee('Data berikut hanya contoh')
            ->assertSee('Alya Putri (Contoh)');
    }

    public function test_unknown_class_slug_returns_not_found(): void
    {
        $this->get(route('kelas.show', ['slug' => 'kelas-tidak-ada']))
            ->assertNotFound();
    }

    public function test_article_list_and_detail_are_available(): void
    {
        $this->get(route('artikel.index'))
            ->assertOk()
            ->assertSee('Mulai Belajar Programming dari Mana?')
            ->assertSee('Mengenal HTML dan CSS untuk Pemula')
            ->assertSee('Apa yang Bisa Dibuat dengan Laravel?')
            ->assertSee('Tips Belajar Coding dengan Konsisten')
            ->assertSee('Membuat Portofolio Pertama');

        $this->get(route('artikel.show', ['slug' => 'belajar-laravel']))
            ->assertOk()
            ->assertSee('Apa yang Bisa Dibuat dengan Laravel?');
    }

    public function test_contact_form_validates_inputs_and_shows_success_message(): void
    {
        $this->from(route('kontak'))
            ->followingRedirects()
            ->post(route('kontak.kirim'), [
                'nama' => 'A',
                'email' => 'bukan-email',
                'pesan' => 'Hai',
            ])
            ->assertOk()
            ->assertSee('value="A"', false)
            ->assertSee('invalid-feedback');

        $this->post(route('kontak.kirim'), [
            'nama' => 'Alya',
            'email' => 'alya@example.com',
            'pesan' => 'Saya ingin tahu tentang kelas web.',
        ])
            ->assertRedirect(route('kontak'))
            ->assertSessionHas('sukses', 'Terima kasih Alya, pesan kamu sudah diterima!');
    }
}
