<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pemesanan Hotel Online</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <div class="logo-wrap">
            <img src="logo2.png" alt="Logo Digitalheir" style="max-height: 55px; width: auto;">
        </div>
        <nav class="header-nav">
            <span>digitalheir.co</span>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="hero-tagline">Pengalaman Menginap Premium</p>
        <h1 class="hero-title">Pesan Kamar<br>Hotel Online</h1>
        <p class="hero-desc">Isi formulir di bawah ini untuk melakukan pemesanan. <br>Kami siap memberikan layanan terbaik untuk kenyamanan Anda.</p>
        <a href="#form-section" class="btn-hero">Mulai Pemesanan &darr;</a>
    </div>
</section>

<section class="form-section" id="form-section">
    <div class="container">
        <h2 class="section-title">Formulir Pemesanan</h2>
        <p class="section-desc">Pastikan seluruh data diisi dengan benar dan Semua kolom bertanda <span class="req">*</span> wajib diisi.</p>

        <form action="proses.php" method="POST" id="bookingForm" novalidate>

            <div class="form-card">
                <div class="form-card-header">
                    <div class="card-num">01</div>
                    <div>
                        <h3 class="card-title">Data Pribadi</h3>
                        <p class="card-desc">Informasi identitas pemesan</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group full">
                        <label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap"
                               placeholder="Masukkan nama lengkap sesuai KTP" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Alamat Email <span class="req">*</span></label>
                        <input type="email" id="email" name="email"
                               placeholder="contoh@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <label for="nomor_telepon">Nomor Telepon <span class="req">*</span></label>
                        <input type="tel" id="nomor_telepon" name="nomor_telepon"
                               placeholder="08xx-xxxx-xxxx" required>
                    </div>
                    <div class="form-group full">
                        <label for="alamat_lengkap">Alamat Lengkap <span class="req">*</span></label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3"
                                  placeholder="Jalan, Kelurahan, Kecamatan, Kota, Provinsi" required></textarea>
                    </div>
                    <div class="form-group full">
                        <label for="nomor_identitas">Nomor Identitas (KTP/Paspor) <span class="req">*</span></label>
                        <input type="text" id="nomor_identitas" name="nomor_identitas"
                               placeholder="16 digit NIK atau nomor paspor" required>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header">
                    <div class="card-num">02</div>
                    <div>
                        <h3 class="card-title">Detail Pemesanan</h3>
                        <p class="card-desc">Pilih tipe kamar dan tanggal menginap</p>
                    </div>
                </div>

                <div class="room-grid">
                    <label class="room-card">
                        <input type="radio" name="tipe_kamar" value="Standard" required>
                        <div class="room-card-inner">
                            <div class="room-icon">🛏</div>
                            <div class="room-name">Standard</div>
                            <div class="room-price">Rp 500.000 / malam</div>
                            <div class="room-features">1 Bed · 24m² · AC · TV</div>
                        </div>
                    </label>
                    <label class="room-card">
                        <input type="radio" name="tipe_kamar" value="Deluxe" required>
                        <div class="room-card-inner">
                            <div class="room-icon">🛋</div>
                            <div class="room-name">Deluxe</div>
                            <div class="room-price">Rp 850.000 / malam</div>
                            <div class="room-features">2 Bed · 36m² · AC · TV · Bathtub</div>
                        </div>
                    </label>
                    <label class="room-card">
                        <input type="radio" name="tipe_kamar" value="Suite" required>
                        <div class="room-card-inner">
                            <div class="room-icon">🏨</div>
                            <div class="room-name">Suite</div>
                            <div class="room-price">Rp 1.500.000 / malam</div>
                            <div class="room-features">King Bed · 52m² · Lounge · Minibar</div>
                        </div>
                    </label>
                    <label class="room-card">
                        <input type="radio" name="tipe_kamar" value="Presidential" required>
                        <div class="room-card-inner">
                            <div class="room-icon">👑</div>
                            <div class="room-name">Presidential</div>
                            <div class="room-price">Rp 3.500.000 / malam</div>
                            <div class="room-features">2 King Bed · 120m² · Butler · Jacuzzi</div>
                        </div>
                    </label>
                </div>

                <div class="form-grid mt-20">
                    <div class="form-group">
                        <label for="jumlah_tamu">Jumlah Tamu <span class="req">*</span></label>
                        <select id="jumlah_tamu" name="jumlah_tamu" required>
                            <option value="">-- Pilih Jumlah --</option>
                            <option value="1">1 Tamu</option>
                            <option value="2">2 Tamu</option>
                            <option value="3">3 Tamu</option>
                            <option value="4">4 Tamu</option>
                            <option value="5">5+ Tamu</option>
                        </select>
                    </div>
                    <div class="form-group">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_checkin">Tanggal Check-in <span class="req">*</span></label>
                        <input type="date" id="tanggal_checkin" name="tanggal_checkin" required>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_checkout">Tanggal Check-out <span class="req">*</span></label>
                        <input type="date" id="tanggal_checkout" name="tanggal_checkout" required>
                    </div>
                </div>
            </div>
            <div class="form-card">
                <div class="form-card-header">
                    <div class="card-num">03</div>
                    <div>
                        <h3 class="card-title">Fasilitas Tambahan</h3>
                        <p class="card-desc">Pilih fasilitas sesuai kebutuhan (opsional)</p>
                    </div>
                </div>
                <div class="facility-grid">
                    <label class="facility-item">
                        <input type="checkbox" name="fasilitas[]" value="Sarapan">
                        <div class="facility-box">
                            <span class="facility-icon">🍳</span>
                            <span class="facility-name">Sarapan</span>
                        </div>
                    </label>
                    <label class="facility-item">
                        <input type="checkbox" name="fasilitas[]" value="WiFi">
                        <div class="facility-box">
                            <span class="facility-icon">📶</span>
                            <span class="facility-name">WiFi</span>
                        </div>
                    </label>
                    <label class="facility-item">
                        <input type="checkbox" name="fasilitas[]" value="Antar Jemput">
                        <div class="facility-box">
                            <span class="facility-icon">🚗</span>
                            <span class="facility-name">Antar Jemput</span>
                        </div>
                    </label>
                    <label class="facility-item">
                        <input type="checkbox" name="fasilitas[]" value="Kolam Renang">
                        <div class="facility-box">
                            <span class="facility-icon">🏊</span>
                            <span class="facility-name">Kolam Renang</span>
                        </div>
                    </label>
                    <label class="facility-item">
                        <input type="checkbox" name="fasilitas[]" value="Gym">
                        <div class="facility-box">
                            <span class="facility-icon">🏋</span>
                            <span class="facility-name">Gym</span>
                        </div>
                    </label>
                    <label class="facility-item">
                        <input type="checkbox" name="fasilitas[]" value="Spa">
                        <div class="facility-box">
                            <span class="facility-icon">💆</span>
                            <span class="facility-name">Spa</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header">
                    <div class="card-num">04</div>
                    <div>
                        <h3 class="card-title">Metode Pembayaran</h3>
                        <p class="card-desc">Pilih metode pembayaran yang Anda inginkan</p>
                    </div>
                </div>
                <div class="payment-grid">
                    <label class="payment-item">
                        <input type="radio" name="metode_pembayaran" value="Transfer Bank" required>
                        <div class="payment-box">
                            <span class="payment-icon">🏦</span>
                            <span class="payment-name">Transfer Bank</span>
                            <span class="payment-desc">BCA, Mandiri, BNI, BRI</span>
                        </div>
                    </label>
                    <label class="payment-item">
                        <input type="radio" name="metode_pembayaran" value="Kartu Kredit" required>
                        <div class="payment-box">
                            <span class="payment-icon">💳</span>
                            <span class="payment-name">Kartu Kredit</span>
                            <span class="payment-desc">Visa, Mastercard, JCB</span>
                        </div>
                    </label>
                    <label class="payment-item">
                        <input type="radio" name="metode_pembayaran" value="E-Wallet" required>
                        <div class="payment-box">
                            <span class="payment-icon">📱</span>
                            <span class="payment-name">E-Wallet</span>
                            <span class="payment-desc">GoPay, OVO, Dana, ShopeePay</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header">
                    <div class="card-num">05</div>
                    <div>
                        <h3 class="card-title">Permintaan Khusus</h3>
                        <p class="card-desc">Catatan atau permintaan tambahan (opsional)</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group full">

                        <textarea id="permintaan_khusus" name="permintaan_khusus" rows="5"
                                  placeholder="Contoh nya butuh extra bed, alergi sesuatu, dekat lift, lantai tertentu, dan lain lain."></textarea>
                    </div>
                </div>
            </div>

            <div class="submit-area">
                <p class="submit-note">Dengan menekan tombol di bawah, Anda menyetujui syarat &amp; ketentuan kami.</p>
                <button type="submit" class="btn-submit">
                    Kirim Pemesanan Sekarang &rarr;
                </button>
            </div>

        </form>
    </div>
</section>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-logo">GRAND HOTEL &amp; RESORT</div>
        <p class="footer-copy">Sistem Pemesanan Hotel Online</p>
    </div>
</footer>

<div class="fixed-green-box">
    <a href="https://wa.me/628311877712" target="_blank" class="fixed-green-box" style="display: flex; justify-content: center; align-items: center; color: white; font-size: 28px; text-decoration: none;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30" fill="#FFFFFF">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
    </svg>
</a>
</div>

<script src="script.js"></script>
</body>
</html>
