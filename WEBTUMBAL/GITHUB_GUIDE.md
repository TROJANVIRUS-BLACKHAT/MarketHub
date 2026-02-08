# 🐙 PANDUAN UPLOAD KE GITHUB

Panduan ini menjelaskan cara meng-upload proyek MarketHub Anda ke GitHub agar bisa disimpan secara online atau dibagikan ke teman.

---

## 1. Persiapan Awal

1.  **Install Git:**
    *   Download dan install Git dari [git-scm.com](https://git-scm.com/).
    *   Cek instalasi di terminal: `git --version`.

2.  **Punya Akun GitHub:**
    *   Daftar di github.com jika belum punya.

---

## 2. Membuat Repository

1.  Login ke GitHub.
2.  Klik tombol **+** (pojok kanan atas) -> **New repository**.
3.  Nama Repository: `markethub-project` (atau nama lain).
4.  Visibility: **Public**.
5.  Klik **Create repository**.

---

## 3. Upload Kode (Terminal VS Code)

Buka terminal di VS Code (`Ctrl + ` `), lalu jalankan perintah berikut satu per satu:

```bash
# 1. Inisialisasi Git
git init

# 2. Masukkan semua file ke antrian
git add .

# 3. Simpan perubahan (Commit)
git commit -m "Upload pertama website MarketHub"

# 4. Ubah nama cabang utama ke 'main'
git branch -M main

# 5. Sambungkan ke GitHub (Ganti URL dengan URL repository Anda sendiri!)
# Contoh: git remote add origin https://github.com/username/markethub.git
git remote add origin https://github.com/USERNAME_ANDA/NAMA_REPO.git

# 6. Upload (Push)
git push -u origin main
```

---

## ⚠️ Catatan Penting: Database

GitHub **HANYA** menyimpan kode (file PHP, CSS, HTML). Database MySQL di XAMPP **TIDAK** ikut ter-upload otomatis.

Agar teman Anda bisa menjalankan proyek ini:
1.  Pastikan file `includes/db.sql` sudah ada di dalam folder proyek.
2.  Teman Anda harus membuat database baru di phpMyAdmin mereka dan meng-import file `db.sql` tersebut.

---

## 🔄 Cara Update (Jika ada perubahan kode)

Jika Anda mengedit kode dan ingin mengupdate di GitHub:

```bash
git add .
git commit -m "Update fitur baru"
git push
```