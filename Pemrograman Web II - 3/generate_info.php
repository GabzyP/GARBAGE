<?php

require_once('vendor/autoload.php');

$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

$pdf->SetCreator('Gabriel Glenn Peter Pardede');
$pdf->SetAuthor('Gabriel Glenn Peter Pardede');
$pdf->SetTitle('Mengenal Library PHP & TCPDF');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->AddPage();

$pdf->SetMargins(20, 20, 20);
$pdf->SetAutoPageBreak(true, 20);

$html = '
<style>
    body { font-family: helvetica, sans-serif; font-size: 10pt; color: #333333; }
    h1 { font-size: 14pt; font-weight: bold; text-align: center; color: #2c3e50; line-height: 1.5; margin-bottom: 10px; }
    h2 { font-size: 12pt; font-weight: bold; color: #2980b9; line-height: 1.5; margin-top: 15px; margin-bottom: 5px; }
    p { font-size: 10pt; line-height: 1.6; text-align: left; color: #444444; margin-bottom: 8px; }
    .highlight { color: #e74c3c; font-weight: bold; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background-color: #2c3e50; color: #ffffff; font-size: 10pt; font-weight: bold; text-align: left; padding: 6px; border: 1px solid #2c3e50; }
    td { font-size: 10pt; color: #333333; padding: 6px; border: 1px solid #bdc3c7; }
    tr:nth-child(even) td { background-color: #f9f9f9; }
</style>

<h1>Mengenal Library PHP &amp; TCPDF</h1>

<h2>1. Apa itu Library PHP?</h2>
<p>
    Library PHP merupakan sekumpulan kode yang telah dikemas sedemikian rupa
    untuk membantu para pengembang web dalam menyelesaikan tugas-tugas spesifik
    tanpa harus menulis logika dari awal. Dengan menggunakan library, proses
    pengembangan aplikasi menjadi jauh lebih efisien, terstandarisasi, dan lebih
    aman karena biasanya library populer dikelola oleh komunitas global yang besar.
</p>
<p>
    Analogi sederhananya: bayangkan membangun sebuah rumah. Kita tidak perlu
    membuat paku sendiri atau menenun kabel listrik sendiri — cukup beli komponen
    jadi dari toko bangunan. Dalam dunia pemrograman, Library PHP adalah
    "toko bangunan" tersebut.
</p>

<h2>2. Mengenal Library TCPDF</h2>
<p>
    <span class="highlight">TCPDF</span> adalah salah satu library PHP paling
    populer untuk menghasilkan dokumen PDF secara dinamis. Library ini mendukung
    berbagai fitur kompleks seperti pembuatan tabel, penyisipan gambar, barcode,
    hingga konversi otomatis dari format HTML dan CSS menjadi tampilan PDF yang
    presisi. Keunggulan utamanya adalah kemampuan kustomisasi yang sangat luas
    tanpa memerlukan ekstensi pihak ketiga pada server.
</p>

<table>
    <tr>
        <th>Fitur Utama</th>
        <th>Manfaat</th>
    </tr>
    <tr>
        <td>Autoloading (Composer)</td>
        <td>Memudahkan manajemen file library.</td>
    </tr>
    <tr>
        <td>HTML to PDF</td>
        <td>Mempercepat styling dokumen.</td>
    </tr>
    <tr>
        <td>Tabel &amp; Gambar</td>
        <td>Mendukung pembuatan laporan terstruktur.</td>
    </tr>
    <tr>
        <td>Barcode &amp; QR Code</td>
        <td>Cocok untuk invoice dan sertifikat digital.</td>
    </tr>
    <tr>
        <td>UTF-8 Support</td>
        <td>Mendukung karakter multibahasa termasuk Indonesia.</td>
    </tr>
</table>

<h2>3. Peran Composer dalam Manajemen Library</h2>
<p>
    Composer adalah alat <i>dependency management</i> untuk PHP yang berfungsi
    layaknya seorang manajer proyek. Tugas utamanya adalah membaca file
    <b>composer.json</b>, mengunduh library yang dibutuhkan dari repositori
    Packagist, lalu menyimpannya di dalam folder <b>vendor/</b>. Dengan satu
    perintah <code>composer require</code>, seluruh proses instalasi beserta
    dependensi yang menyertai library tersebut akan ditangani secara otomatis.
</p>
<p>
    Setelah proses instalasi selesai, cukup panggil satu baris kode
    <b>require_once(\'vendor/autoload.php\')</b> di awal file PHP untuk
    mengaktifkan semua library yang telah terpasang, tanpa perlu melakukan
    <i>include</i> satu per satu secara manual.
</p>
';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output('mengenal-library-php-tcpdf.pdf', 'I');
?>
