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
