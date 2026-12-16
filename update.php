<?php
include 'koneksi.php';
$npm = $_POST['npm'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$kelas = $_POST['kelas'];
$query = mysqli_query($host, "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', kelas='$kelas' WHERE npm='$npm'");


if($query){
    echo "Data berhasil diupdate.";
    echo "<br/><a href='index.php'>Lihat Semua Data</a>";
}else{
    echo "Data gagal diupdate.";
}
?>