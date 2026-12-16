
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menampilkan Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
    <div class="Judul">
        <h1>Membuat koneksi dengan PHP dan Mysql</h1>
        <h2>Menampilkan Data dari Database</h2>
        <h3>Program Studi Teknik Informatika</h3>
    </div>

    <br/>

    <?php
    if(isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "input") {
            echo "Data berhasil di input.";
        } else if ($_GET['pesan'] == "update") {
            echo "Data berhasil di update.";
        } else if ($_GET['pesan'] == "hapus") {
            echo "Data berhasil di hapus.";
        }
    }
    ?>

    <br/>

    <a class="tombol" href="input.php">+ Tambah Data Baru</a>

    <h3>Data Mahasiswa</h3>

    <table border="1" class="table">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
            <th>Opsi</th>
        </tr>

        <?php
        include "koneksi.php";

        $query = mysqli_query($host, "SELECT * FROM mahasiswa")
        or die(mysqli_error($host));

        while($data = mysqli_fetch_array($query)){
        ?>

        <tr>
            <td><?php echo $data['npm']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['kelas']; ?></td>
            <td>
                <a href="edit1.php?npm=<?php echo $data['npm']; ?>">Edit</a> |
                <a href="hapus.php?npm=<?php echo $data['npm']; ?>">Hapus</a>
            </td>
        </tr>

        <?php
        }
        ?>
    </table>
</body>
</html>
