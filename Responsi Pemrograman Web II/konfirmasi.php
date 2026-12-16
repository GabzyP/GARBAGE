<?php

$status = $_GET['status'] ?? '';

if ($status === 'success') {
    $booking_id    = intval($_GET['id'] ?? 0);
    $nama          = htmlspecialchars($_GET['nama']       ?? '');
    $email         = htmlspecialchars($_GET['email']      ?? '');
    $telepon       = htmlspecialchars($_GET['telepon']    ?? '');
    $alamat        = htmlspecialchars($_GET['alamat']     ?? '');
    $identitas     = htmlspecialchars($_GET['identitas']  ?? '');
    $tipe_kamar    = htmlspecialchars($_GET['tipe_kamar'] ?? '');
    $jumlah_tamu   = intval($_GET['jumlah_tamu']          ?? 0);
    $checkin       = htmlspecialchars($_GET['checkin']    ?? '');
    $checkout      = htmlspecialchars($_GET['checkout']   ?? '');
    $fasilitas     = htmlspecialchars($_GET['fasilitas']  ?? '');
    $pembayaran    = htmlspecialchars($_GET['pembayaran'] ?? '');
    $catatan       = htmlspecialchars($_GET['catatan']    ?? '');

    $lama_malam = 0;
    if ($checkin && $checkout) {
        $d1 = new DateTime($checkin);
        $d2 = new DateTime($checkout);
        $lama_malam = $d2->diff($d1)->days;
    }

    $harga_map = [
        'Standard'     => 500000,
        'Deluxe'       => 850000,
        'Suite'        => 1500000,
        'Presidential' => 3500000,
    ];
    $harga_per_malam = $harga_map[$tipe_kamar] ?? 0;
    $total_harga = $harga_per_malam * $lama_malam;

    $fmt_checkin  = $checkin  ? (new DateTime($checkin))->format('d F Y')  : '-';
    $fmt_checkout = $checkout ? (new DateTime($checkout))->format('d F Y') : '-';
}

$kode_booking = 'GHR-' . date('Ymd') . '-' . str_pad($booking_id ?? 0, 4, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pemesanan - Grand Hotel &amp; Resort</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="logo-wrap">
            <img src="logo2.png" alt="Logo Digitalheir" style="max-height: 50px; width: auto;">
        </div>
        <nav class="header-nav">
            <span>Konfirmasi Pemesanan</span>
        </nav>
    </div>
</header>

<section class="result-section">
    <div class="container">

        <?php if ($status === 'success'): ?>

        <div class="result-card result-success animate-in">

            <div class="success-banner">
                <div class="success-check">✓</div>
                <div>
                    <h2 class="result-title">Pemesanan Berhasil!</h2>
                    <p class="result-msg">Data Anda telah berhasil kami simpan. Berikut adalah ringkasan pemesanan Anda.</p>
                </div>
            </div>

            <div class="booking-code-box">
                <span class="booking-code-label">Kode Pemesanan Anda</span>
                <span class="booking-code"><?php echo $kode_booking; ?></span>
                <span class="booking-code-note">Simpan kode ini untuk keperluan check-in</span>
            </div>

            <div class="detail-section">
                <h3 class="detail-section-title">📋 Data Pribadi</h3>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">Nama Lengkap</span>
                        <span class="detail-value"><?php echo $nama; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?php echo $email; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Nomor Telepon</span>
                        <span class="detail-value"><?php echo $telepon; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">No. Identitas (KTP/Paspor)</span>
                        <span class="detail-value"><?php echo $identitas; ?></span>
                    </div>
                    <div class="detail-item full">
                        <span class="detail-label">Alamat</span>
                        <span class="detail-value"><?php echo $alamat; ?></span>
                    </div>
                </div>
            </div>

            <div class="detail-section">
                <h3 class="detail-section-title">🏨 Detail Kamar</h3>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">Tipe Kamar</span>
                        <span class="detail-value badge-room"><?php echo $tipe_kamar; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Jumlah Tamu</span>
                        <span class="detail-value"><?php echo $jumlah_tamu; ?> orang</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Check-in</span>
                        <span class="detail-value"><?php echo $fmt_checkin; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Check-out</span>
                        <span class="detail-value"><?php echo $fmt_checkout; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Lama Menginap</span>
                        <span class="detail-value"><?php echo $lama_malam; ?> malam</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Harga per Malam</span>
                        <span class="detail-value">Rp <?php echo number_format($harga_per_malam, 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>

            <?php if (!empty($fasilitas)): ?>
            <div class="detail-section">
                <h3 class="detail-section-title">✨ Fasilitas Tambahan</h3>
                <div class="facility-tags">
                    <?php foreach (explode(', ', $fasilitas) as $f): ?>
                        <span class="facility-tag"><?php echo trim($f); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="detail-section">
                <h3 class="detail-section-title">💳 Pembayaran</h3>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">Metode Pembayaran</span>
                        <span class="detail-value"><?php echo $pembayaran; ?></span>
                    </div>
                </div>
            </div>

            <?php if (!empty($catatan)): ?>
            <div class="detail-section">
                <h3 class="detail-section-title">📝 Permintaan Khusus</h3>
                <p class="catatan-text"><?php echo $catatan; ?></p>
            </div>
            <?php endif; ?>

            <div class="total-box">
                <div class="total-inner">
                    <span class="total-label">Estimasi Total Biaya</span>
                    <span class="total-value">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                    <span class="total-note"><?php echo $lama_malam; ?> malam × Rp <?php echo number_format($harga_per_malam, 0, ',', '.'); ?></span>
                </div>
            </div>

            <div class="confirm-actions">
                <a href="index.php" class="btn-back">&larr; Pesan Kembali</a>
                <button onclick="window.print()" class="btn-print">🖨 Cetak Konfirmasi</button>
            </div>
        </div>

        <?php else: ?>
        <div class="result-card result-error animate-in">
            <div class="result-icon">❌</div>
            <h2 class="result-title">Pemesanan Gagal</h2>
            <p class="result-msg">Terjadi kesalahan, data gagal disimpan. Silakan coba lagi atau hubungi tim kami.</p>
            <a href="index.php" class="btn-back">&larr; Kembali ke Formulir</a>
        </div>
        <?php endif; ?>

    </div>
</section>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-logo">GRAND HOTEL &amp; RESORT</div>
        <p class="footer-copy">Sistem Pemesanan Hotel Online</p>
    </div>
</footer>

<div class="fixed-green-box">
    <a href="https://wa.me/6281234567890" target="_blank" class="fixed-green-box" style="display: flex; justify-content: center; align-items: center; text-decoration: none;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30" fill="#FFFFFF">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
    </svg>
    </a>
</div>

</body>
</html>
