<?php
$host   = 'localhost';
$user   = 'root';       
$pass   = '';              
$dbname = 'db_inventaris';

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    redirect('Koneksi database gagal: ' . $conn->connect_error, 'error');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('Akses tidak diizinkan.', 'error');
}

$nama_barang   = trim($_POST['nama_barang']   ?? '');
$status_barang = trim($_POST['status_barang'] ?? '');
$kategori_arr  = $_POST['kategori'] ?? [];      

if ($nama_barang === '') {
    redirect('Nama barang tidak boleh kosong.', 'error');
}
if ($status_barang === '') {
    redirect('Status barang wajib dipilih.', 'error');
}
if (empty($kategori_arr)) {
    redirect('Pilih minimal satu kategori.', 'error');
}

$kategori = implode(', ', array_map('trim', $kategori_arr));

$gambar_filename = '';  

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

    $file       = $_FILES['gambar'];
    $max_size   = 5 * 1024 * 1024;          
    $allowed    = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        redirect('Gagal mengunggah berkas. Kode error: ' . $file['error'], 'error');
    }

    if ($file['size'] > $max_size) {
        redirect('Ukuran gambar melebihi batas 5 MB.', 'error');
    }

    $finfo     = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);
    if (!in_array($mime_type, $allowed)) {
        redirect('Tipe berkas tidak diizinkan. 
        Gunakan JPG, PNG, WEBP, atau GIF.', 'error');
    }

    $upload_dir = __DIR__ . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext              = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename_no_ext  = pathinfo($file['name'], PATHINFO_FILENAME);
    $clean_name       = preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename_no_ext);
    $gambar_filename  = $clean_name . '.' . strtolower($ext);
    $dest             = $upload_dir . $gambar_filename;

    $counter = 1;
    while (file_exists($dest)) {
        $gambar_filename = $clean_name . '_' . $counter . '.' . strtolower($ext);
        $dest = $upload_dir . $gambar_filename;
        $counter++;
    }

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        redirect('Gagal memindahkan berkas yang diunggah.', 'error');
    }
}

$sql  = "INSERT INTO barang (nama_barang, kategori, status_barang, gambar)
         VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    redirect('Persiapan query gagal: ' . $conn->error, 'error');
}

$stmt->bind_param('ssss', $nama_barang, $kategori, $status_barang, $gambar_filename);

if ($stmt->execute()) {
    $id_baru = $stmt->insert_id;
    $stmt->close();
    $conn->close();
    redirect("Data berhasil disimpan! ID Barang: #$id_baru", 'ok');
} else {
    $err = $stmt->error;
    $stmt->close();
    $conn->close();
    redirect('Gagal menyimpan data: ' . $err, 'error');
}

function redirect(string $pesan, string $status): never
{
    $url = 'input.php?pesan=' . urlencode($pesan) . '&status=' . urlencode($status);
    header('Location: ' . $url);
    exit;
}
