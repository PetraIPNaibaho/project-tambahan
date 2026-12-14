# Beyond the White Coat — Personal Academic Portfolio

Aplikasi web portofolio akademik pribadi berbasis **Laravel (Blade + Tailwind CSS v4)** untuk mata kuliah **Etika Profesi — 2026**, disusun oleh **Refisania Simatupang** (NIM `20251320035`, Program Studi Keselamatan dan Kesehatan Kerja (K3), Universitas Matana).

## Struktur Bagian

1. **01. Home** — Cover akademik *Beyond the White Coat*, foto profil formal (`public/images/profile.jpg`), identitas ringkas, dan sambutan singkat.
2. **02. About Me** — Kartu informasi pribadi & akademik dua kolom serta narasi deskripsi diri, latar belakang pendidikan, minat, pengalaman kolaborasi, motivasi, dan tujuan pembelajaran.
3. **03. Learning Materials** — Tiga kartu modul utama (Module 01, Module 02, Module 04) dengan modal interaktif **"Read Full Assignment"** untuk membaca *Deskripsi Materi* dan *Hal yang Dipelajari* secara penuh.
4. **04. Projects** — Daftar proyek individu & Kelompok 3 lengkap dengan filter jenis tugas, tujuan, kontribusi pribadi, hasil, tautan dokumen, dan pratinjau dokumentasi.
5. **05. Documentation** — Galeri foto responsif dengan filter kategori dan lightbox preview interaktif.
6. **06. Reflection** — Enam bagian refleksi akhir perkuliahan Etika Profesi yang terstruktur.

## Menjalankan Secara Lokal

```bash
php artisan serve
```

Untuk membangun ulang aset CSS/JS setelah perubahan:

```bash
npm run build
```

Untuk memperbarui teks, tautan dokumen, atau foto dokumentasi, cukup ubah file [`config/portfolio.php`](config/portfolio.php) dan simpan gambar ke folder `public/images/`.
