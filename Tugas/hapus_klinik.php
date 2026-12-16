
<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM klinik WHERE id = ?";
$stmt = mysqli_prepare($host, $query);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("location:klinikdata.php");
    exit;
} else {
    echo "Data gagal dihapus: " . mysqli_error($host);
}

mysqli_stmt_close($stmt);
?>
