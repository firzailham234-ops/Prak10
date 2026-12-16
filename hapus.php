<?php
include 'koneksi.php';
$npm = $_GET['npm'];
$query = mysqli_query($host, "DELETE FROM mahasiswa WHERE npm='$npm'");
if($query){
    echo "Data berhasil dihapus.";
    header("Location: index.php?pesan=hapus");
}else{
    echo "Data gagal dihapus.";
}
?>