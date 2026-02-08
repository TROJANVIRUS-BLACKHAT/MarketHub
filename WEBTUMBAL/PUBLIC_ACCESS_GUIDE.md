# 🌐 PANDUAN AKSES PUBLIK MARKETHUB

Dokumen ini menjelaskan cara membuat proyek MarketHub yang berjalan di localhost (XAMPP) dapat diakses oleh orang lain melalui internet untuk keperluan demo atau presentasi.

---

## 📋 Persiapan Awal

1.  **Pastikan XAMPP Berjalan**
    *   Buka XAMPP Control Panel.
    *   Start module **Apache** (Port 80) dan **MySQL** (Port 3306).
    *   Pastikan website bisa dibuka di browser lokal: `http://localhost/WEBTUMBAL/`

2.  **Buka VS Code**
    *   Buka folder proyek `WEBTUMBAL` di VS Code.

---

## 🚀 Metode 1: Fitur "PORTS" VS Code (Direkomendasikan)

Fitur bawaan VS Code ini paling mudah karena tidak perlu install aplikasi tambahan.

1.  **Buka Panel Ports**
    *   Tekan `Ctrl + J` untuk membuka panel bawah.
    *   Klik tab **PORTS**. (Jika tidak ada, klik kanan di area tab panel -> centang **Ports**).

2.  **Forward Port 80**
    *   Klik tombol **Forward a Port**.
    *   Ketik **80** lalu tekan Enter.
    *   *Login:* Jika diminta login ke GitHub/Microsoft, silakan login.

3.  **Ubah Visibility ke Public**
    *   Lihat daftar port yang muncul.
    *   Klik kanan pada baris Port 80.
    *   Pilih **Port Visibility** > **Public**.
    *   *Penting:* Jika tetap Private, orang lain tidak bisa buka linknya.

4.  **Dapatkan Link**
    *   Salin alamat di kolom **Forwarded Address**.
    *   Link biasanya berakhiran `.vscode-app.net`.
    *   **Link Akses:** `https://[ALAMAT-FORWARDED]/WEBTUMBAL/`

---

## 🚇 Metode 2: Menggunakan Ngrok

Gunakan metode ini jika fitur VS Code bermasalah.

1.  **Install Ngrok**
    *   Download dari ngrok.com.
    *   Extract file `ngrok.exe`.

2.  **Jalankan Perintah**
    *   Buka Terminal di VS Code (`Ctrl + ` `).
    *   Ketik perintah:
        ```bash
        ngrok http 80
        ```

3.  **Dapatkan Link**
    *   Lihat baris **Forwarding** di terminal.
    *   Salin link HTTPS (contoh: `https://a1b2-c3d4.ngrok-free.app`).
    *   **Link Akses:** `https://[LINK-NGROK]/WEBTUMBAL/`

---

## ⚠️ Catatan Penting

1.  **Database Config (`includes/config.php`)**
    *   Biarkan `$servername = "localhost";`.
    *   Kode PHP berjalan di komputer Anda, jadi tetap mengakses database lokal Anda.

2.  **Gambar & Asset**
    *   Karena codingan menggunakan *relative path* (contoh: `uploads/products/foto.jpg`), gambar akan tetap tampil normal saat diakses publik.

3.  **Jangan Tutup Terminal/VS Code**
    *   Koneksi publik akan putus jika VS Code ditutup atau XAMPP dimatikan.