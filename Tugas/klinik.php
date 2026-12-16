
<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$keluhan = $_POST['keluhan'];

$query = "INSERT INTO klinik
(nama, jenis_kelamin, tanggal_lahir, alamat, no_hp, keluhan)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($host, $query);

mysqli_stmt_bind_param(
    $stmt, "ssssss",
    $nama, $jenis_kelamin, $tanggal_lahir,
    $alamat, $no_hp, $keluhan
);

if (mysqli_stmt_execute($stmt)) {
    echo "Data pasien berhasil disimpan!";
} else {
    echo "Data gagal disimpan: " . mysqli_error($host);
}

mysqli_stmt_close($stmt);
?>

<br><br>
<a href="Formulir_Kliniksehat.html">Kembali ke Formulir</a>
<br>
<a href="Klinikdata.php">Lihat Semua Data</a>
