    <table border="1" class="table">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Nik</th>
            <th>Jenis Kelamin</th>
            <th>No Hp</th>
            <th>Email</th>
            <th>Jenis Keanggotaan</th>
        </tr>

        <?php
        include "koneksi.php";

        $query = mysqli_query($host, "SELECT * FROM perpustakaan")
        or die(mysqli_error($host));

        while($data = mysqli_fetch_array($query)){
        ?>

        <tr>
            <td><?php echo $data['id']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['nik']; ?></td>
            <td><?php echo $data['jenis_kelamin']; ?></td>
            <td><?php echo $data['no_hp']; ?></td>
            <td><?php echo $data['email']; ?></td>
            <td><?php echo $data['jenis_keanggotaan']; ?></td>
            <td>
                <a href="update_perpus.php?id=<?php echo $data['id']; ?>">Edit</a> |
                <a href="hapus_perpus.php?id=<?php echo $data['id']; ?>">Hapus</a>
            </td>
        </tr>

        <?php
        }
        ?>
    </table>