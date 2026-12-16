
<?php
include "koneksi.php";

$query = mysqli_query($host, "SELECT * FROM service_motor")
or die(mysqli_error($host));
?>

<h2>DATA SERVICE MOTOR</h2>

<a href="Formulir_Servicesmotor.html">Tambah Data</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>No Hp</th>
        <th>Tanggal Service</th>
        <th>Keluhan</th>
    </tr>

    <?php
    while ($data = mysqli_fetch_array($query)) {
    ?>

    <tr>
        <td><?php echo $data['id']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['no_hp']; ?></td>
        <td><?php echo $data['tanggal_service']; ?></td>
        <td><?php echo $data['keluhan']; ?></td>
        <td>
            <a href="update_service.php?id=<?php echo $data['id']; ?>">Edit</a> |
            <a href="hapus_service.php?id=<?php echo $data['id']; ?>">Hapus</a>
        </td>
    </tr>

    <?php
    }
    ?>

</table>
</body>
</html>
