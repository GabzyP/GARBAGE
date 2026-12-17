<?php
$pesan   = $_GET['pesan']   ?? '';
$status  = $_GET['status']  ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Inventaris Gabuji</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($pesan): ?>
<div class="toast <?= $status === 'ok' ? 'success' : 'error' ?>" id="toast">
  <?= htmlspecialchars($pesan) ?>
</div>
<script>
  setTimeout(() => {
    const t = document.getElementById('toast');
    if (t) t.style.opacity = '0';
  }, 3500);
</script>
<?php endif; ?>

<div class="card">
  <div class="brand">
    <div class="brand-icon">
      <img src="boyoung.jpg" alt="Gabuzy" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
    </div>
    <div>
      <h1>Sistem <span>Inventaris</span></h1>
      <div class="subtitle">Input Data Barang</div>
    </div>
  </div>
  <div class="divider"></div>

  <form action="proses.php" method="POST" enctype="multipart/form-data">

    <div class="form-group">
      <label class="field-label" for="nama_barang">Nama Barang</label>
      <input type="text" id="nama_barang" name="nama_barang" 
      placeholder="Masukkan Nama Barang" required>
    </div>

    <div class="form-group">
      <label class="field-label">Status Barang</label>
      <div class="radio-row">
        <?php
        $statuses = ['Tersedia', 'Dipinjam', 'Rusak', 'Tidak Aktif'];
        foreach ($statuses as $s):
          $id = 'status_' . strtolower(str_replace(' ', '_', $s));
        ?>
        <div class="radio-pill">
          <input type="radio" id="<?= $id ?>" name="status_barang"
                 value="<?= $s ?>" <?= $s === 'Tersedia' ? 'checked' : '' ?>>
          <label for="<?= $id ?>"><?= $s ?></label>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="form-group">
      <label class="field-label">Kategori <span style="color:var(--muted);font-size:10px;">(pilih satu atau lebih)</span></label>
      <div class="check-grid">
        <?php
        $kategoriList = ['Elektronik', 'Furnitur', 'ATK', 'Kendaraan', 'Peralatan', 'Lainnya'];
        foreach ($kategoriList as $k):
          $kid = 'kat_' . strtolower($k);
        ?>
        <div class="check-item">
          <input type="checkbox" id="<?= $kid ?>" name="kategori[]" value="<?= $k ?>">
          <label for="<?= $kid ?>">
            <span class="box">
              <svg viewBox="0 0 12 12" fill="none" stroke="#0e0f13" stroke-width="2"
                   stroke-linecap="round" stroke-linejoin="round">
                <polyline points="1.5 6 4.5 9 10.5 3"/>
              </svg>
            </span>
            <?= $k ?>
          </label>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="form-group">
      <label class="field-label">Foto Barang</label>
      <div class="file-drop">
        <input type="file" id="gambar" name="gambar"
               accept="image/jpeg,image/png,image/webp,image/gif"
               onchange="showFileName(this)">
        <div class="upload-icon">📷</div>
        <p><strong>Klik untuk memilih</strong> atau seret gambar ke sini</p>
        <p style="font-size:11px;margin-top:4px;">JPG, PNG, WEBP, GIF maksimal 5 MB</p>
        <p id="file-name"></p>
      </div>
    </div>

    <button type="submit" class="btn-submit">Simpan Data Barang</button>
  </form>
</div>

<script>
function showFileName(input) {
  const el = document.getElementById('file-name');
  if (input.files.length) {
    const file = input.files[0];
    el.textContent = '✓ ' + file.name;
    
    const namaBarangInput = document.getElementById('nama_barang');
    if (!namaBarangInput.value) {
      namaBarangInput.value = file.name.replace(/\.[^/.]+$/, "");
    }
  } else {
    el.textContent = '';
  }
}
</script>
</body>
</html>
