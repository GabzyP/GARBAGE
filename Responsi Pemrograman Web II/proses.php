<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

$nama_lengkap       = sanitize($_POST['nama_lengkap']       ?? '');
$email              = sanitize($_POST['email']              ?? '');
$nomor_telepon      = sanitize($_POST['nomor_telepon']      ?? '');
$alamat_lengkap     = sanitize($_POST['alamat_lengkap']     ?? '');
$nomor_identitas    = sanitize($_POST['nomor_identitas']    ?? '');
$tipe_kamar         = sanitize($_POST['tipe_kamar']         ?? '');
$jumlah_tamu        = intval($_POST['jumlah_tamu']          ?? 0);
$tanggal_checkin    = sanitize($_POST['tanggal_checkin']    ?? '');
$tanggal_checkout   = sanitize($_POST['tanggal_checkout']   ?? '');
$metode_pembayaran  = sanitize($_POST['metode_pembayaran']  ?? '');
$permintaan_khusus  = sanitize($_POST['permintaan_khusus']  ?? '');

$fasilitas_arr = $_POST['fasilitas'] ?? [];
$fasilitas = implode(', ', array_map('sanitize', $fasilitas_arr));

$errors = [];

if (empty($nama_lengkap))    $errors[] = "Nama Lengkap wajib diisi.";
if (empty($email))           $errors[] = "Email wajib diisi.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";
if (empty($nomor_telepon))   $errors[] = "Nomor Telepon wajib diisi.";
if (empty($alamat_lengkap))  $errors[] = "Alamat Lengkap wajib diisi.";
if (empty($nomor_identitas)) $errors[] = "Nomor Identitas wajib diisi.";
if (empty($tipe_kamar))      $errors[] = "Tipe Kamar wajib dipilih.";
if ($jumlah_tamu <= 0)       $errors[] = "Jumlah Tamu wajib dipilih.";
if (empty($tanggal_checkin)) $errors[] = "Tanggal Check-in wajib diisi.";
if (empty($tanggal_checkout))$errors[] = "Tanggal Check-out wajib diisi.";
if (!empty($tanggal_checkin) && !empty($tanggal_checkout)) {
    if (strtotime($tanggal_checkout) <= strtotime($tanggal_checkin)) {
        $errors[] = "Tanggal Check-out harus setelah tanggal Check-in.";
    }
}
if (empty($metode_pembayaran)) $errors[] = "Metode Pembayaran wajib dipilih.";

if (!empty($errors)) {
    $_SESSION['booking_errors'] = $errors;
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Validasi Gagal - Pemesanan Hotel</title>
        <link rel="stylesheet" href="style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    </head>
    <body>
    <header class="site-header">
        <div class="header-inner">
            <div class="logo-wrap">
                <img src="logo2.png" alt="Logo Digitalheir" style="max-height: 50px; width: auto;">
            </div>
        </div>
    </header>
    <section class="result-section">
        <div class="container">
            <div class="result-card result-error">
                <div class="result-icon">⚠️</div>
                <h2 class="result-title">Data Tidak Lengkap</h2>
                <p class="result-msg">Terjadi kesalahan, data gagal disimpan. Mohon lengkapi data berikut:</p>
                <ul class="error-list">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo $err; ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="javascript:history.back()" class="btn-back">&larr; Kembali ke Formulir</a>
            </div>
        </div>
    </section>
    <div class="fixed-green-box"></div>
    </body>
    </html>
    <?php
    exit;
}

$conn = getConnection();

$sql = "INSERT INTO pemesanan 
        (nama_lengkap, email, nomor_telepon, alamat_lengkap, nomor_identitas,
         tipe_kamar, jumlah_tamu, tanggal_checkin, tanggal_checkout,
         fasilitas, metode_pembayaran, permintaan_khusus)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Error - Pemesanan Hotel</title>
        <link rel="stylesheet" href="style.css">
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    </head>
    <body>
    <header class="site-header">
        <div class="header-inner">
            <div class="logo-wrap">
                <img src="logo2.png" alt="Logo Digitalheir" style="max-height: 50px; width: auto;">
            </div>
        </div>
    </header>
    <section class="result-section">
        <div class="container">
            <div class="result-card result-error">
                <div class="result-icon">❌</div>
                <h2 class="result-title">Terjadi Kesalahan</h2>
                <p class="result-msg">Terjadi kesalahan, data gagal disimpan. Silakan coba lagi atau hubungi administrator.</p>
                <a href="index.php" class="btn-back">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </section>
    <div class="fixed-green-box">
        <a href="https://wa.me/6281234567890" target="_blank" class="fixed-green-box" style="display: flex; justify-content: center; align-items: center; text-decoration: none;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30" fill="#FFFFFF">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
    </svg>
        </a>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$stmt->bind_param("ssssssisssss",
    $nama_lengkap,
    $email,
    $nomor_telepon,
    $alamat_lengkap,
    $nomor_identitas,
    $tipe_kamar,
    $jumlah_tamu,
    $tanggal_checkin,
    $tanggal_checkout,
    $fasilitas,
    $metode_pembayaran,
    $permintaan_khusus
);

$berhasil = $stmt->execute();
$booking_id = $conn->insert_id;
$stmt->close();
$conn->close();

if ($berhasil) {
    $params = http_build_query([
        'id'                => $booking_id,
        'nama'              => $nama_lengkap,
        'email'             => $email,
        'telepon'           => $nomor_telepon,
        'alamat'            => $alamat_lengkap,
        'identitas'         => $nomor_identitas,
        'tipe_kamar'        => $tipe_kamar,
        'jumlah_tamu'       => $jumlah_tamu,
        'checkin'           => $tanggal_checkin,
        'checkout'          => $tanggal_checkout,
        'fasilitas'         => $fasilitas,
        'pembayaran'        => $metode_pembayaran,
        'catatan'           => $permintaan_khusus,
        'status'            => 'success'
    ]);
    header("Location: konfirmasi.php?$params");
    exit;
} else {
    header("Location: konfirmasi.php?status=gagal");
    exit;
}
?>
