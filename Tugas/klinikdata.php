
<?php
include "koneksi.php";

$query = mysqli_query($host, "SELECT * FROM klinik")
or die(mysqli_error($host));
?>

<h2>DATA PASIEN KLINIK SEHAT</h2>

<a href="Formulir_KlinikSehat.html">Tambah Data</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIK</th>
        <th>Jenis Kelamin</th>
        <th>No HP</th>
        <th>Email</th>
        <th>Jenis Keanggotaan</th>
        <th>Aksi</th>
    </tr>

    <?php
    while ($data = mysqli_fetch_array($query)) {
    ?>

    <tr>
        <td><?php echo $data['id']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['jenis_kelamin']; ?></td>
        <td><?php echo $data['tanggal_lahir']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['no_hp']; ?></td>
        <td><?php echo $data['keluhan']; ?></td>
        <td>
            <a href="update_klinik.php?id=<?php echo $data['id']; ?>">Edit</a> |
            <a href="hapus_klinik.php?id=<?php echo $data['id']; ?>">Hapus</a>
        </td>
    </tr>

    <?php
    }
    ?>

</table>
</body>
</html>
