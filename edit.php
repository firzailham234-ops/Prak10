<<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data di Database dengan PHP</title>
    <link rel="stylesheet"  href="style.css" type="text/css">
</head>
<body>
    <div class="judul">
        <h1>Update Data di Database dengan PHP</h1>
        <h2>Update Data Mahasiswa</h2>
        <h3>www.unipma.com</h3>
    </div>
    <br/>
    <a href="index.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit Data Mahasiswa</h3>  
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
            $query = mysqli_query($host, "SELECT * FROM mahasiswa") or die(mysqli_error($host));
            while($data = mysqli_fetch_array($query)){
                echo "<tr>";
                echo "<td>".$data['npm']."</td>";
                echo "<td>".$data['nama']."</td>";
                echo "<td>".$data['alamat']."</td>";
                echo "<td>".$data['kelas']."</td>";
                echo "</tr>";
                echo "<td><a href='edit.php?npm=".$data['npm']."'>Edit</a></td>";
                echo "<td><a href='hapus.php?npm=".$data['npm']."'>Hapus</a></td>";
            }
    ?>
</body>
</html>