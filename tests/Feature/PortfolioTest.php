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

        // Projects (3 deliverable: Presentasi Draf PDF, Video Wawancara YouTube, Laporan Akhir DOCX)
        $response->assertSee('04. PROJECTS');
        $response->assertSee('GROUP 03 — DRAFT PRESENTATION');
        $response->assertSee('26 Oktober 2026');
        $response->assertSee('View Presentation');
        $response->assertSee('Download Presentation (PDF)');
        $response->assertSee('files/ppt_etika_profesi_kelompok_3.pdf');
        $response->assertSee('GROUP 03 — INTERVIEW VIDEO');
        $response->assertSee('14 Desember 2026');
        $response->assertSee('https://www.youtube.com/embed/ncdB_wMX9-o');
        $response->assertSee('https://youtu.be/ncdB_wMX9-o?si=FzQ65FuuMbf1WUvn');
        $response->assertSee('Watch on YouTube');
        $response->assertSee('GROUP 03 — FINAL RESEARCH REPORT');
        $response->assertSee('View Report');
        $response->assertSee('Download Report (DOCX)');
        $response->assertSee('files/Laporan_UAS_Etika_Profesi_Kelompok_3.docx');
        $response->assertSee('Deskripsi Laporan');

        // Documentation (tanpa label 01/02 — PROJECT MOMENT)
        $response->assertSee('05. DOCUMENTATION');
        $response->assertDontSee('01 — PROJECT MOMENT');
        $response->assertDontSee('02 — PROJECT MOMENT');

        // Reflection (quote, 3 nilai utama, dan 3 sub-bagian rubrik) & Footer
        $response->assertSee('06. REFLECTION');
        $response->assertSee('Looking Back, Moving Forward.');
        $response->assertSee('Integrity');
        $response->assertSee('Communication');
        $response->assertSee('Responsibility');
        $response->assertSee('01. Lessons Learned');
        $response->assertSee('What I Learned About Professional Ethics');
        $response->assertSee('02. My Contribution');
        $response->assertSee('My Role in the Group Project');
        $response->assertSee('03. My Professional Values');
        $response->assertSee('The Values I Will Carry Forward');
        $response->assertDontSee('Kembali ke Atas');
    }

    public function test_profile_image_and_project_files_exist_in_public_directory(): void
    {
        $this->assertFileExists(public_path('images/profile.jpg'));
        $this->assertFileExists(public_path('files/ppt_etika_profesi_kelompok_3.pdf'));
        $this->assertFileExists(public_path('files/Laporan_UAS_Etika_Profesi_Kelompok_3.docx'));
    }

    public function test_report_download_endpoint_returns_docx_file(): void
    {
        $response = $this->get('/report/download');

        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=Laporan_UAS_Etika_Profesi_Kelompok_3.docx');
    }
}
