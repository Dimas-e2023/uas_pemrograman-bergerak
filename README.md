# PLN Inspeksi K3

Aplikasi **PLN Inspeksi K3** adalah sistem berbasis web modern yang dirancang untuk mendigitalkan dan menyederhanakan proses pelaporan Inspeksi Keselamatan dan Kesehatan Kerja (K3) di lingkungan Gardu Induk (GI) PT PLN (Persero) Unit Pemelihara Transmisi Madiun.

**Mahasiswa:**
- **Nama:** Dimas Bayu Saputra
- **NIM:** 2305101113

---

## ?? Fitur Utama
1. **PWA (Progressive Web App):** Aplikasi dapat diinstal ke layar utama (*Home Screen*) perangkat seluler dan mendukung akses *offline* melalui *Service Worker*.
2. **Formulir Inspeksi 3W (What, Who, When):** Sistem pelaporan yang interaktif dan efisien.
3. **Tanda Tangan Digital:** Mendukung tanda tangan manual (canvas) maupun unggah foto.
4. **QR Code Dinamis:** Akses cepat ke form lapangan melalui QR Code unik di setiap Gardu Induk.
5. **UI/UX Elegan:** Desain responsif menggunakan Tailwind CSS dengan tipografi *Plus Jakarta Sans*.

## ??? Teknologi yang Digunakan
- **Backend**: Laravel 11
- **Frontend**: Tailwind CSS
- **PWA**: manifest.json, Service Worker
- **Tunneling**: Ngrok

## ?? Menjalankan Proyek dengan Ngrok
Karena PWA memerlukan HTTPS agar *Service Worker* berfungsi, gunakan 
grok untuk akses publik:

1. **Jalankan server lokal:**
   `ash
   php artisan serve
   `
2. **Jalankan Ngrok:**
   `ash
   ngrok http 8000
   `
3. **Akses di HP:** Buka URL https://...ngrok-free.app dari browser HP Anda dan klik " Install\ untuk menambahkannya ke layar utama.

---
4.login admin=Admin UIT JBM
- __NIP (Username):__ `000000`

- __Password:__ `password`


## ?? Lisensi
Hak cipta © 2026 PT PLN (Persero) UIT JBM.
