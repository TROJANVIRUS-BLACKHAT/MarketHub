# 🛠️ SOLUSI JIKA MASIH GAGAL (TROUBLESHOOTING)

Jika perintah `php` tidak dikenali atau link publik tidak bisa dibuka, ikuti langkah perbaikan berikut ini.

---

## 🚑 Solusi 1: Gunakan Full Path PHP (Masalah Command Error)

Jika saat mengetik `php -S ...` muncul error *"php is not recognized..."*, itu karena Windows tidak tahu lokasi PHP XAMPP Anda. Gunakan alamat lengkapnya.

1.  Matikan Apache di XAMPP (Stop), tapi **biarkan MySQL tetap Start**.
2.  Buka Terminal VS Code di folder `WEBTUMBAL`.
3.  Ketik perintah ini persis (copy-paste):

    ```powershell
    C:\xampp\php\php.exe -S 0.0.0.0:8080
    ```

4.  Jika muncul tulisan `Listening on http://0.0.0.0:8080`, berarti server **SUDAH JALAN**.
5.  Sekarang coba akses lokal dulu: `http://localhost:8080`. Jika bisa, lanjut ke langkah publikasi.

### Apa Langkah Selanjutnya? (Publikasi)

Setelah server berjalan dengan perintah di atas, Anda bisa mempublikasikannya dengan dua cara:
1.  **Gunakan Fitur Ports VS Code** (Cara termudah, lihat panduan `PUBLIC_ACCESS_GUIDE.md`).
2.  **Gunakan Ngrok** (Jika cara pertama gagal, lihat **Solusi 2** di bawah ini).

---

## 🚑 Solusi 2: Gunakan Ngrok (Masalah Link Publik Error)

Jika fitur "Ports" di VS Code loading terus atau error, gunakan **Ngrok**. Ini adalah tool standar industri untuk membuat localhost jadi online.

**Langkah-langkah:**

1.  **Download Ngrok**: Cari di Google "Download Ngrok" (gratis).
2.  **Pindahkan File**:
    *   Buka file ZIP yang baru didownload.
    *   Cari file bernama `ngrok.exe`.
    *   Klik kanan file itu -> **Copy**.
    *   Buka folder proyek Anda: `C:\xampp\htdocs\WEBTUMBAL`.
    *   Klik kanan di area kosong -> **Paste**.
3.  **Setting Token (Wajib)**:
    *   Login di website Ngrok (dashboard.ngrok.com).
    *   Salin "Your Authtoken".
    *   Di terminal VS Code, ketik: `.\ngrok config add-authtoken [TOKEN_ANDA]`
4.  **Jalankan Server**:
    *   Pastikan server PHP (Solusi 1) sedang berjalan di terminal.
    *   ATAU, nyalakan Apache XAMPP (Port 80).
5.  **Buka Terminal Baru** di VS Code (klik tanda `+` di panel terminal).
6.  Ketik perintah sesuai server yang Anda pakai:

    *   **Jika pakai Solusi 1 (PHP Built-in):**
        ```powershell
        .\ngrok http 8080
        ```
    *   **Jika pakai XAMPP Apache Biasa:**
        ```powershell
        .\ngrok http 80
        ```

7.  Salin link `https://xxxx-xxxx.ngrok-free.app` yang muncul di layar. Link ini bisa dibuka siapa saja di internet.

---

## 📝 Checklist Terakhir

1.  **Database Error?** Pastikan module **MySQL** di XAMPP Control Panel statusnya **Start (Hijau)**.
2.  **Firewall?** Jika muncul popup Windows Firewall saat menjalankan perintah, klik **Allow Access**.
3.  **Link 404?** Jika pakai Ngrok + XAMPP (Port 80), linknya harus ditambah nama folder: `https://[link-ngrok]/WEBTUMBAL/`.
    *   Jika pakai Ngrok + PHP Built-in (Port 8080), linknya langsung: `https://[link-ngrok]/`.

---

## 🚑 Solusi 3: Halaman Blank / Putih (Tidak Ada Tampilan)

Jika Anda bisa membuka halaman awal, tapi saat masuk ke **Shop** atau **Dashboard** layarnya putih kosong (blank), ini biasanya karena **Error Database** atau **Error PHP** yang tersembunyi.

**Penyebab Utama:**
1.  **MySQL Belum Jalan:** Anda menjalankan PHP lewat terminal, tapi lupa menyalakan MySQL di XAMPP.
2.  **Error Program:** Ada kesalahan kode yang tidak muncul di layar.

**Cara Memperbaiki:**

1.  **Cek XAMPP Control Panel:**
    *   Pastikan module **MySQL** statusnya **Start (Hijau)**.
    *   *Ingat:* Perintah `php -S` di terminal hanya menjalankan PHP, tidak menjalankan Database.

2.  **Nyalakan Pesan Error (Debugging):**
    *   Buka file `includes/config.php`.
    *   Tambahkan kode ini di baris paling atas (setelah `<?php`):
        ```php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ```
    *   Refresh halaman yang blank. Sekarang pesan error asli akan muncul untuk membantu perbaikan.

---

## ❓ FAQ: Bisakah Jalan Tanpa XAMPP?

**Tanya:** "Bisakah saya menjalankan web hanya dengan perintah port (`php -S`) tanpa membuka XAMPP?"

**Jawab:**
*   **Web Server:** BISA. Perintah `php -S` menggantikan fungsi **Apache** di XAMPP.
*   **Database:** **TIDAK BISA**. Website ini butuh database untuk login dan data produk.
*   **Solusi:** Anda tetap harus membuka XAMPP Control Panel dan klik **Start** pada bagian **MySQL** saja. (Apache boleh dimatikan/Stop).
