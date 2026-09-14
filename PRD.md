# Product Requirements Document (PRD)
# Aplikasi PLN Inspeksi K3 (Manajemen & Pelaporan K3 Gardu Induk)

---

## 1. Ringkasan Eksekutif (Executive Summary)
Aplikasi **PLN Inspeksi K3** adalah sistem berbasis web (Laravel 11 & Tailwind CSS) yang dirancang untuk mendigitalkan dan menyederhanakan proses pelaporan Inspeksi Keselamatan dan Kesehatan Kerja (K3) di lingkungan Gardu Induk (GI) PT PLN (Persero). Aplikasi ini dirancang agar dapat diakses secara optimal lintas perangkat (Laptop dan Smartphone) baik secara lokal maupun publik menggunakan static domain Ngrok, dilengkapi fitur QR Code dinamis per Gardu Induk, pratinjau dokumen PDF secara real-time, tanda tangan digital, manajemen master data terpusat, dan rekap laporan real-time.

---

## 2. Tujuan Produk (Product Goals)
1. **Digitalisasi Penuh**: Menggantikan formulir kertas manual inspeksi K3 Gardu Induk dengan form web responsif yang dapat diakses via QR Code di lokasi GI.
2. **Aksesibilitas Multi-Device**: Memastikan kestabilan akses via Laptop dan HP menggunakan *Static Domain Ngrok* (`implode-mounting-plus.ngrok-free.dev`) dan *Trusted Proxies* HTTPS.
3. **Standarisasi Dokumen Resmi PLN**: Menghasilkan dokumen laporan berstandar korporat PLN lengkap dengan logo resmi, kop surat, tabel temuan 3W (What, Who, When), dan pengesahan tanda tangan digital ganda (Petugas Inspeksi & Pimpinan/Manajer).
4. **Pengalaman Pengguna (UI/UX) Modern**: Tampilan bersih, intuitif, tombol aksi instan, navigasi drawer responsif untuk perangkat mobile, dan pengurutan Gardu Induk alfabetis cerdas.

---

## 3. Fitur Utama & Spesifikasi Fungsional

### A. Panel Admin (Admin Dashboard)
- **Autentikasi Aman**: Login admin dengan kredensial terenkripsi (username & password).
- **Beranda & Statistik Real-Time**: Menampilkan ringkasan jumlah laporan masuk, jumlah Gardu Induk terdaftar, petugas, dan penanggung jawab dengan sistem polling otomatis setiap 10 detik.
- **Manajemen Laporan (Rekap & Moderasi)**:
  - Filter laporan berdasarkan Gardu Induk secara alfabetis dan tanggal inspeksi.
  - Detail Laporan (`show`): Menampilkan rincian temuan, foto/catatan, dan penandatangan.
  - **Pratinjau & Cetak PDF**: Mengunduh atau melihat dokumen PDF laporan inspeksi resmi berstandar PLN.
  - **Hapus Laporan**: Fitur penghapusan laporan oleh admin yang disertai konfirmasi pop-up dan pembersihan file tanda tangan di storage server secara otomatis.
- **Kelola Gardu Induk (GI)**:
  - Pengurutan nama GI secara **alfabetis cerdas** (mengabaikan prefix seperti `150kV`, `70kV`, `GITET` saat pengurutan agar rapi).
  - Generator **QR Code Dinamis** untuk setiap Gardu Induk yang dilengkapi label teks nama GI di bawah QR.
- **Master Data Petugas & QR Input**: Mengelola daftar petugas dan menyediakan tautan/QR cepat untuk form input lapangan.
- **Master WHO (Penanggung Jawab / Pimpinan)**: Mengelola daftar pejabat/manajer yang berwenang menandatangani laporan inspeksi.
- **Profil Admin Ber-Tab / Accordion**: Pengaturan pembaruan Nama, NIP, serta Ganti Password admin dalam antarmuka tab/accordion yang rapi.

### B. Form Input Lapangan (Petugas Inspeksi)
- **Akses via Scan QR / Token**: Petugas dapat memindai QR Code di Gardu Induk atau membuka link khusus token untuk langsung mengisi form inspeksi.
- **Form 3W (What, Who, When)**: Kotak temuan inspeksi interaktif dengan badge border tegas dan tombol *WHO* pilihan instan berlatar warna dinamis.
- **Pratinjau Laporan (Preview PDF Modal)**: Fitur unggulan bagi penginput untuk mempratinjau hasil akhir laporan dalam format simulasi dokumen resmi PLN secara *real-time* sebelum data dikirim/submit.
- **Tanda Tangan Digital**: Canvas tanda tangan digital langsung di layar HP/Laptop untuk Petugas dan Manajer/Penanggung Jawab.
- **Riwayat Laporan & Unduh PDF Publik**: Penginput dapat melihat riwayat laporan yang pernah dikirimkan pada token tersebut dan mengunduh ulang PDF-nya.

---

## 4. Arsitektur Teknis & Teknologi
- **Backend Framework**: Laravel 11 (PHP 8.2+)
- **Frontend Framework**: Tailwind CSS (CDN v3), Alpine.js / Vanilla JavaScript
- **Database**: SQLite (Default, ringan dan cepat untuk deployment lokal/server kecil)
- **Storage**: Laravel Local Storage (`storage/app/public`) untuk file tanda tangan & aset
- **Tunneling / Publikasi**: Ngrok Static Domain (`implode-mounting-plus.ngrok-free.dev`) dengan `$middleware->trustProxies(at: '*')` di `bootstrap/app.php` untuk dukungan HTTPS reverse proxy.

---

## 5. Keamanan & Konvensi Kode
- **CSRF Protection**: Aktif pada seluruh form POST.
- **Data Validation**: Validasi ketat pada Controller untuk setiap input form dan unggahan file.
- **Git Version Control**: Kode sumber dikelola dengan Git dan siap di-push ke GitHub repository.
