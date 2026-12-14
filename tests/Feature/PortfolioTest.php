<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_portfolio_home_page_renders_all_required_sections_and_excludes_modul_mingguan(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Navigation & Hero
        $response->assertSee('PERSONAL ACADEMIC PORTFOLIO');
        $response->assertSee('Beyond the White Coat');
        $response->assertSee('A Collection of Learning, Experiences, and Reflections.');
        $response->assertSee('Etika Profesi — 2026');
        $response->assertSee('images/profile.jpg');

        // Identity & About Me
        $response->assertSee('Refisania Simatupang');
        $response->assertSee('20251320035');
        $response->assertSee('Keselamatan dan Kesehatan Kerja (K3)');
        $response->assertSee('Desain, K3, dan Arsitektur');
        $response->assertSee('Universitas Matana');
        $response->assertSee('Dr. Susy Tan, S.H., M.H., M.Th.');
        $response->assertSee('K3 25 Malam');
        $response->assertSee('Occupational Health and Safety Student');

        // Learning Materials (3 modules, no Modul Mingguan)
        $response->assertSee('MODULE 01 — Refleksi Etika Profesi');
        $response->assertSee('Belajar dari Tanda Bahaya yang Diabaikan');
        $response->assertSee('MODULE 02 — Resume Pembahasan Etika Profesi');
        $response->assertSee('Integritas dan Tanggung Jawab dalam Etika Profesi');
        $response->assertSee('MODULE 04 — Role Morality');
        $response->assertSee('Ketika Tanggung Jawab Profesi Bertemu dengan Moral Pribadi');
        $response->assertSee('Read Full Assignment');
        $response->assertDontSee('Modul Mingguan');

        // Projects, Documentation & Reflection
        $response->assertSee('04. PROJECTS');
        $response->assertSee('05. DOCUMENTATION');
        $response->assertSee('06. REFLECTION');
        $response->assertSee('Pengalaman Selama Mengikuti Perkuliahan Etika Profesi');
        $response->assertSee('Kesimpulan dan Harapan ke Depan');
    }

    public function test_profile_image_exists_in_public_directory(): void
    {
        $this->assertFileExists(public_path('images/profile.jpg'));
    }
}
