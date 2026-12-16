
<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$no_hp = $_POST['no_hp'];
$tanggal_service = $_POST['tanggal_service'];
$keluhan = $_POST['keluhan'];

$query = "INSERT INTO service_motor
(nama, no_hp, tanggal_service, keluhan)
VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($host, $query);

mysqli_stmt_bind_param(
    $stmt, "ssss",
    $nama, $no_hp, $tanggal_service, $keluhan
);

if (mysqli_stmt_execute($stmt)) {
    echo "Data service motor berhasil disimpan!";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($host);
}
?>
<br><a href="Formulir_Servicesmotor.html">Kembali ke Formulir</a>
