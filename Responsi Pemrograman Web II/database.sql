CREATE DATABASE IF NOT EXISTS hotel_pemesanan;
USE hotel_pemesanan;

CREATE TABLE IF NOT EXISTS pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(20) NOT NULL,
    alamat_lengkap TEXT NOT NULL,
    nomor_identitas VARCHAR(30) NOT NULL,
    tipe_kamar ENUM('Standard','Deluxe','Suite','Presidential') NOT NULL,
    jumlah_tamu INT NOT NULL,
    tanggal_checkin DATE NOT NULL,
    tanggal_checkout DATE NOT NULL,
    fasilitas TEXT,
    metode_pembayaran ENUM('Transfer Bank','Kartu Kredit','E-Wallet') NOT NULL,
    permintaan_khusus TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
