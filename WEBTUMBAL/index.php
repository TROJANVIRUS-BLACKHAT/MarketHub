<?php
session_start();

// Jika user sudah login, redirect ke shop
if (isset($_SESSION['user_id'])) {
    header("Location: shop.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketHub - Jual Beli Aman & Terpercaya</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .hero-section {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            color: white;
            padding: 100px 20px;
            text-align: center;
            min-height: 60vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .hero-section h1 { font-size: 3.5rem; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
        .hero-section p { font-size: 1.2rem; margin-bottom: 40px; max-width: 600px; }
        .cta-buttons { display: flex; gap: 20px; }
        .btn { padding: 15px 40px; border-radius: 30px; text-decoration: none; font-weight: bold; transition: transform 0.3s; }
        .btn:hover { transform: translateY(-3px); }
        .btn-primary { background: white; color: #6c5ce7; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-outline { border: 2px solid white; color: white; }
        .features { display: flex; justify-content: center; gap: 30px; padding: 60px 20px; margin-top: -50px; flex-wrap: wrap; }
        .feature-card { background: white; padding: 30px; border-radius: 15px; width: 250px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .feature-icon { font-size: 3rem; margin-bottom: 15px; }
        .feature-card h3 { color: #333; margin-bottom: 10px; }
        .feature-card p { color: #666; font-size: 0.9rem; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="hero-section">
        <h1>🛍️ MarketHub</h1>
        <p>Platform marketplace modern dengan sistem keamanan Credit Score dan Anti-Fraud terintegrasi untuk kenyamanan transaksi Anda.</p>
        <div class="cta-buttons">
            <a href="login.php" class="btn btn-primary">Masuk Sekarang</a>
            <a href="register.php" class="btn btn-outline">Daftar Akun</a>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>Aman & Terpercaya</h3>
            <p>Dilengkapi sistem deteksi fraud otomatis untuk melindungi pembeli.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⭐</div>
            <h3>Reputasi Penjual</h3>
            <p>Cek Credit Score penjual sebelum membeli untuk transaksi bebas was-was.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💳</div>
            <h3>Pembayaran Mudah</h3>
            <p>Dukung QRIS, Transfer Bank, dan COD dengan konfirmasi instan.</p>
        </div>
    </div>
</body>
</html>