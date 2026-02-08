# 🚀 CARA MENJALANKAN TANPA LOCALHOST (PHP BUILT-IN SERVER)

Jika Anda mengalami kendala menggunakan Apache XAMPP (Port 80), gunakan metode ini. Kita akan menjalankan server PHP sendiri langsung dari terminal VS Code.

---

## 1. Persiapan

1.  **Matikan Apache XAMPP** (Klik Stop pada module Apache di XAMPP Control Panel).
2.  **Biarkan MySQL XAMPP Tetap Jalan** (Database tetap butuh MySQL).
3.  Buka VS Code di folder `WEBTUMBAL`.

---

## 2. Jalankan Server via Terminal

1.  Buka Terminal VS Code (`Ctrl + ` `).
2.  Ketik perintah berikut dan tekan **Enter**:

    ```bash
    php -S 0.0.0.0:8080
    ```

    *Penjelasan: `0.0.0.0` artinya server bisa diakses dari semua IP, dan `8080` adalah port khusus agar tidak bentrok.*

3.  Terminal akan menampilkan: `Listening on http://0.0.0.0:8080`. **Jangan tutup terminal ini.**

---

## 3. Cara Mengakses

Sekarang cara akses website Anda sedikit berubah (tidak perlu ketik nama folder lagi):

*   **Akses Lokal (Browser Sendiri):**
    Buka: `http://localhost:8080`

*   **Akses Jaringan Lokal (HP/Laptop lain satu WiFi):**
    1.  Cari IP Address komputer Anda (buka CMD, ketik `ipconfig`, cari IPv4 Address, misal `192.168.1.5`).
    2.  Buka di HP: `http://192.168.1.5:8080`

---

## 4. Cara Akses Publik (Internet) via VS Code

Agar teman di luar kota bisa akses:

1.  Tekan `Ctrl + J` di VS Code, buka tab **PORTS**.
2.  Klik **Forward a Port**.
3.  Masukkan angka **8080** (sesuai perintah php tadi).
4.  Klik kanan pada port 8080 -> **Port Visibility** -> **Public**.
5.  Salin link yang muncul di kolom *Forwarded Address*.

---

## ⚠️ Perbedaan Penting

Saat menggunakan metode ini, struktur link berubah:

*   **XAMPP Biasa:** `http://localhost/WEBTUMBAL/login.php`
*   **Metode Ini:** `http://localhost:8080/login.php`

*(Nama folder `WEBTUMBAL` hilang dari URL karena kita menjalankan server langsung DI DALAM folder tersebut).*