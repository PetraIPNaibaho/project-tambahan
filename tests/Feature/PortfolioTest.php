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

        // Identity & About Me (tanpa card Fokus Kompetensi)
        $response->assertSee('Refisania Simatupang');
        $response->assertSee('20251320035');
        $response->assertSee('Keselamatan dan Kesehatan Kerja (K3)');
        $response->assertSee('Desain, K3, dan Arsitektur');
        $response->assertSee('Universitas Matana');
        $response->assertSee('Dr. Susy Tan, S.H., M.H., M.Th.');
        $response->assertSee('K3 25 Malam');
        $response->assertSee('Occupational Health and Safety Student');
        $response->assertSee('Lihat Learning Materials');
        $response->assertDontSee('Fokus Kompetensi');

        // Learning Materials (5 modules, tanpa prefix MODULE XX / LEARNING MATERIAL XX)
        $response->assertSee('Refleksi Etika Profesi');
        $response->assertSee('Belajar dari Tanda Bahaya yang Diabaikan');
        $response->assertSee('Resume Pembahasan Etika Profesi');
        $response->assertSee('Integritas dan Tanggung Jawab dalam Etika Profesi');
        $response->assertSee('Role Morality');
        $response->assertSee('Ketika Tanggung Jawab Profesi Bertemu dengan Moral Pribadi');
        $response->assertSee('Ringkasan Materi Etika Profesi K3');
        $response->assertSee('Komunikasi dalam Penerapan K3');
        $response->assertSee('INDIVIDUAL ASSIGNMENT');
        $response->assertSee('Read Full Assignment');
        $response->assertDontSee('MODULE 01');
        $response->assertDontSee('MODULE 02');
        $response->assertDontSee('MODULE 04');
        $response->assertDontSee('MODULE 05');
        $response->assertDontSee('MODULE 11');
        $response->assertDontSee('LEARNING MATERIAL 01');
        $response->assertDontSee('LEARNING MATERIAL 11');
        $response->assertDontSee('Tugas Minggu 4 —');
        $response->assertDontSee('Modul Mingguan');

        // Projects (tanpa prefix Project 01/02 dan tanpa label GROUP 03)
        $response->assertSee('04. PROJECTS');
        $response->assertSee('Video Project');
        $response->assertSee('https://www.youtube.com/embed/ncdB_wMX9-o');
        $response->assertSee('https://www.youtube.com/watch?v=ncdB_wMX9-o');
        $response->assertDontSee('Tempat memasukkan video YouTube');
        $response->assertSee('Laporan Proyek Riset');
        $response->assertSee('Deskripsi Laporan');
        $response->assertDontSee('Project 01 —');
        $response->assertDontSee('Project 02 —');
        $response->assertDontSee('GROUP 03 — ETIKA PROFESI');
        $response->assertDontSee('GROUP 03 — ACADEMIC REPORT');

        // Documentation (tanpa label 01/02 — PROJECT MOMENT)
        $response->assertSee('05. DOCUMENTATION');
        $response->assertDontSee('01 — PROJECT MOMENT');
        $response->assertDontSee('02 — PROJECT MOMENT');

        // Reflection & Footer (tanpa tombol Kembali ke Atas)
        $response->assertSee('06. REFLECTION');
        $response->assertSee('Looking Back, Moving Forward.');
        $response->assertSee('A Lesson Beyond the Classroom');
        $response->assertDontSee('Kembali ke Atas');
    }

    public function test_profile_image_exists_in_public_directory(): void
    {
        $this->assertFileExists(public_path('images/profile.jpg'));
    }

    public function test_report_download_endpoint_returns_docx_file(): void
    {
        $response = $this->get('/report/download');

        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=Laporan-Proyek-Riset-Kelompok-3-Etika-Profesi.docx');
    }
}
