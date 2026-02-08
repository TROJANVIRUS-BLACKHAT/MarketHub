# BAB 3: IMPLEMENTASI SISTEM (CORE CODE & LOGIC)

Dokumen ini memuat implementasi kode program utama (Core Logic) yang membangun fungsi-fungsi krusial dalam sistem MarketHub. Penjelasan teknis disertakan untuk kebutuhan laporan skripsi/tugas akhir serta panduan argumentasi saat sidang.

---

## 1. Lingkungan Pengembangan & Hosting

**Catatan Teknis:** Sistem ini dikembangkan berbasis **PHP Native** dengan database **MySQL**.

*   **Arsitektur Server:** File berekstensi `.php` memerlukan *web server* (Apache/Nginx) untuk memproses logika *server-side* sebelum ditampilkan ke *client*. File tidak dapat dijalankan hanya dengan membukanya di browser layaknya HTML statis.
*   **Deployment:** Untuk implementasi online, seluruh file diunggah ke direktori publik (`public_html`) pada penyedia hosting, dan skema database (`includes/db.sql`) diimpor melalui phpMyAdmin.

---

## 2. Implementasi Kode Inti

### A. Modul Transaksi: Pembayaran & Manajemen Stok
**File:** `payment.php`

Kode ini menangani proses validasi pembayaran dan pemutakhiran data inventaris secara otomatis. Tujuannya adalah menjaga konsistensi data antara status keuangan dan fisik barang.

**Kode Inti:**
```php
// 1. Update status transaksi setelah bukti pembayaran diterima
$update_query = "UPDATE transactions SET payment_status = 'paid', status = 'paid', payment_proof = ?, confirmed_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($update_query);
$stmt->bind_param("si", $payment_proof, $transaction_id);
$stmt->execute();
$stock_query = "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?";
$stock_stmt = $conn->prepare($stock_query);
$stock_stmt->bind_param("iii", $qty, $product_id, $qty);
$stock_stmt->execute();
```

**🎓 Jawaban Sidang:**
*   **Q:** "Bagaimana sistem memastikan stok tidak minus saat dibeli?"
*   **A:** "Saya menggunakan logika SQL `AND stock >= ?` pada query update. Jadi, pengurangan stok hanya terjadi jika jumlah stok saat ini mencukupi jumlah pembelian."

---

### B. Dashboard & Visualisasi Credit Score
**File:** `dashboard.php`

Fitur ini menampilkan skor kredit penjual dengan warna yang dinamis (Hijau/Kuning/Merah) berdasarkan nilai skornya.

**Kode Inti:**
```php
<!-- Logika Pewarnaan Dinamis -->
<div class="score-number" style="color: <?php 
    $cs = isset($user['credit_score']) ? $user['credit_score'] : 100;
    // Logika If-Else untuk menentukan warna
    if ($cs >= 80) echo '#27ae60';      // Hijau (Aman)
    elseif ($cs >= 60) echo '#f39c12';  // Kuning (Waspada)
    else echo '#e74c3c';                // Merah (Bahaya)
?>;">
    <?php echo $cs; ?>/100
</div>
```

**🎓 Jawaban Sidang:**
*   **Q:** "Bagaimana cara kamu mengatur warna Credit Score?"
*   **A:** "Saya menggunakan logika PHP *Server-Side Rendering*. Nilai skor dicek menggunakan kondisi `if-else`. Jika nilai >= 80, kode warna Hex Hijau dicetak ke dalam atribut `style` CSS."

---

### C. Keamanan: Auto-Ban Fraud System
**File:** `report_fraud.php`

Sistem keamanan otomatis yang memblokir (ban) penjual jika terdeteksi melakukan kecurangan berulang kali.

**Kode Inti:**
```php
// 1. Tambah counter fraud (+1)
$update_fraud = $conn->prepare("UPDATE users SET fraud_count = fraud_count + 1 WHERE id = ?");
$update_fraud->execute();
if ($status_result['fraud_count'] >= 3 || $status_result['credit_score'] <= 40) {
    $ban_seller = $conn->prepare("UPDATE users SET is_banned = 1 WHERE id = ?");
    $ban_seller->execute();
}
```

**🎓 Jawaban Sidang:**
*   **Q:** "Kenapa user otomatis di-banned? Siapa yang melakukan ban?"
*   **A:** "Sistem yang melakukannya secara otomatis, Pak/Bu. Setiap kali ada laporan masuk, sistem mengecek `fraud_count`. Jika nilainya mencapai 3, query update `is_banned = 1` dijalankan. Ini mengurangi beban kerja admin."

---

### D. Manajemen Produk: Edit & Upload Gambar
**File:** `edit_product.php`

Logika untuk mengganti gambar produk, termasuk menghapus file gambar lama agar server tidak penuh sampah file.

**Kode Inti:**
```php
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    if (!in_array($file['type'], $allowed_types)) {
        $error = "Format gambar harus JPG, PNG, atau GIF!";
    } else {
        if (file_exists($product['image_url'])) {
            unlink($product['image_url']);
        }
        move_uploaded_file($file['tmp_name'], $image_url);
    }
}
```

**🎓 Jawaban Sidang:**
*   **Q:** "Kalau ganti gambar, gambar lama kemana?"
*   **A:** "Gambar lama dihapus secara fisik dari server menggunakan fungsi PHP `unlink()`. Ini mencegah penumpukan file sampah (garbage files) di hosting."

---

### E. Manajemen Produk: Hapus Permanen
**File:** `delete_product.php`

**Kode Inti:**
```php
// 1. Hapus file fisik gambar dulu
if (file_exists($product['image_url'])) {
    unlink($product['image_url']);
}
$delete_query = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($delete_query);
$stmt->execute();
```

**🎓 Jawaban Sidang:**
*   **Q:** "Kenapa kodenya ada dua tahap?"
*   **A:** "Pertama kita harus membersihkan file gambarnya dari folder `uploads/`. Setelah filenya bersih, baru kita hapus record datanya dari database MySQL agar data tetap konsisten."

---

### F. Fitur Pencarian (Search Engine)
**File:** `shop.php`

Logika pencarian produk berdasarkan kata kunci pada Judul atau Deskripsi.

**Kode Inti:**
```php
$where = "WHERE p.status = 'active'";
if ($search_query) {
    $where .= " AND (p.title LIKE ? OR p.description LIKE ?)";
    $search = "%$search_query%"; 
}
```

**🎓 Jawaban Sidang:**
*   **Q:** "Gimana cara kerja fitur search kamu?"
*   **A:** "Saya menggunakan perintah SQL `LIKE` dengan tanda persen (`%`). Ini memungkinkan pencarian *partial match*. Jadi kalau user cari kata 'Baju', sistem akan menemukan 'Baju Merah', 'Kaos Baju', dll."

---

### G. Keamanan Autentikasi (Login)
**File:** `login.php`

Sistem login menggunakan verifikasi hash untuk keamanan, bukan membandingkan teks biasa (plain text).

**Kode Inti:**
```php
// 1. Ambil data user berdasarkan username ATAU email
$query = "SELECT * FROM users WHERE username = ? OR email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $username_email, $username_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id']; 
        $_SESSION['username'] = $user['username'];
        header("Location: shop.php");
    } else {
        $error = "Password salah!";
    }
}
```

**🎓 Jawaban Sidang:**
*   **Q:** "Apakah password user aman jika database bocor?"
*   **A:** "Aman, Pak/Bu. Karena saya tidak menyimpan password asli, melainkan hasil *hashing* menggunakan algoritma Bcrypt (`password_hash`). Saat login, saya menggunakan `password_verify` untuk mencocokkannya."

---

### H. Registrasi & Hashing Password
**File:** `register.php`

Proses pendaftaran user baru dengan enkripsi password satu arah (hashing) sebelum disimpan ke database.

**Kode Inti:**
```php
// 1. Hash Password (Enkripsi Satu Arah)
// PASSWORD_DEFAULT menggunakan algoritma Bcrypt yang kuat
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$insert_query = "INSERT INTO users (username, email, full_name, password) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($insert_query);
$stmt->bind_param("ssss", $username, $email, $full_name, $hashed_password);
$stmt->execute();
```

---

### I. Logika Review & Rating
**File:** `product_detail.php`

Fitur untuk memberikan ulasan produk. Sistem memvalidasi agar rating berada di rentang 1-5.

**Kode Inti:**
```php
// Validasi Rating (1-5 Bintang)
if ($rating < 1 || $rating > 5) {
    $error = "Rating harus antara 1-5!";
} else {
    $result = submitReview($product_id, $user_id, $product['seller_id'], $rating, $review_text);
    
    if ($result === 'success') {
        $success = "Terima kasih atas ulasan Anda!";
    } elseif ($result === 'already_reviewed') {
        $error = "Anda sudah memberikan ulasan untuk produk ini!";
    }
}
```

---

## 3. Tips Tambahan: Mengganti Tampilan (CSS)

Jika penguji meminta mengganti warna background website secara global.

**File:** `assets/css/style.css`

```css
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa; /* <--- Ganti kode warna ini */
    color: var(--dark-color);
    line-height: 1.6;
}
```
**Jawab:** "Saya mengubah properti `background-color` pada selector `body` di file CSS utama."