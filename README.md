# PLN Inspeksi K3

Aplikasi **PLN Inspeksi K3** adalah sistem berbasis web modern (dibangun dengan **Laravel 11** dan **Tailwind CSS**) yang dirancang untuk mendigitalkan dan menyederhanakan proses pelaporan Inspeksi Keselamatan dan Kesehatan Kerja (K3) di lingkungan Gardu Induk (GI) PT PLN (Persero).

---

## 🌟 Fitur Utama

1. **Formulir Inspeksi 3W (What, Who, When)**
   - Kolom **What** (Temuan Inspeksi) yang interaktif.
   - Pilihan **Who** (Penanggung Jawab / Disposisi) dengan indikator centang interaktif (`✓`) dan counter otomatis.
   - Kolom **When** (Target Selesai) dengan pemilih tanggal.
2. **Pratinjau Dokumen PDF Real-Time (PDF Preview Modal)**
   - Memungkinkan penginput melihat pratinjau hasil akhir dokumen laporan berstandar korporat PLN secara instan sebelum dikirim (*submit*).
3. **Tanda Tangan Digital Fleksibel**
   - Mendukung **Gambar Manual (Canvas)** dengan area tanda tangan yang lapang & proporsional, serta opsi **Upload Foto Tanda Tangan**.
4. **Manajemen Gardu Induk (GI) & QR Code Dinamis**
   - Setiap Gardu Induk memiliki QR Code unik untuk akses form input lapangan secara cepat langsung dari perangkat mobile petugas.
5. **Panel Admin Eksekutif & Audit Trail**
   - Dashboard rekapitulasi laporan, manajemen master data (GI, Petugas, Master WHO), ekspor Excel/CSV dengan filter tanggal/bulan, serta log aktivitas (*audit trail*).
6. **Desain UI/UX Korporat Elegan**
   - Menggunakan tipografi *Plus Jakarta Sans*, kartu dengan sudut lembut (*rounded-2xl*), animasi mikro yang halus, serta tata letak responsif (*sticky sidebar* di desktop & *slide drawer* di mobile).

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel 11
- **Frontend**: Tailwind CSS (CDN), Blade Templates, Plus Jakarta Sans Font
- **Database**: SQLite / MySQL
- **PDF & Signature**: Dompdf / SignaturePad
- **Tunneling / Publikasi**: Ngrok Static Domain

---

## 🚀 Cara Menjalankan Proyek (Development)

Ikuti langkah-langkah berikut di terminal VS Code:

### 1. Clone Repository & Install Dependencies
```bash
git clone https://github.com/Dimas-e2023/web-pln-inpeksi.git
cd web-pln-inpeksi/pln-inspeksi-k3-app
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

### 2. Jalankan Server Lokal (Laravel Artisan)
```bash
php artisan serve
```
*(Akses lokal: `http://127.0.0.1:8000`)*

### 3. Jalankan Ngrok Tunnel (Opsional untuk Akses Publik / HP)
```bash
& "$env:USERPROFILE\ngrok.exe" http --domain=implode-mounting-plus.ngrok-free.dev 8000
```
*(Akses publik: `https://implode-mounting-plus.ngrok-free.dev`)*

---

## 🧪 Menjalankan Pengujian (Testing)
Untuk memastikan seluruh unit & feature test berjalan normal:
```bash
php artisan test
```

---

## 📄 Lisensi
Hak cipta © 2026 PT PLN (Persero) UIT JBM. Hak cipta dilindungi undang-undang.


<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
