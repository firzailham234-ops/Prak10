
<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$nik = $_POST['nik'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];
$jenis_keanggotaan = $_POST['jenis_keanggotaan'];

$query = "INSERT INTO perpustakaan
(nama, nik, jenis_kelamin, alamat, no_hp, email, jenis_keanggotaan)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($host, $query);

mysqli_stmt_bind_param(
    $stmt, "sssssss",
    $nama, $nik, $jenis_kelamin, $alamat,
    $no_hp, $email, $jenis_keanggotaan
);

if (mysqli_stmt_execute($stmt)) {
    echo "Data anggota perpustakaan berhasil disimpan!";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($host);
}
?>
<br><a href="Formulir_Perpuskotamadiun.html">Kembali ke Formulir</a>
