
<?php
include 'koneksi.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $jenis_keanggotaan = $_POST['jenis_keanggotaan'];

    $query = "UPDATE perpustakaan SET
    nama = ?, nik = ?, jenis_kelamin = ?,
    alamat = ?, no_hp = ?, email = ?,
    jenis_keanggotaan = ? WHERE id = ?";

    $stmt = mysqli_prepare($host, $query);

    mysqli_stmt_bind_param(
        $stmt, "sssssssi",
        $nama, $nik, $jenis_kelamin, $alamat,
        $no_hp, $email, $jenis_keanggotaan, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("location:Perpustakaan.php");
        exit;
    } else {
        echo "Data gagal diperbarui: " . mysqli_error($host);
    }
}

$query = mysqli_prepare($host, "SELECT * FROM perpustakaan WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<h2>EDIT DATA PERPUSTAKAAN</h2>

<form method="POST">
    <table>
        <tr>
            <td>Nama Lengkap</td>
            <td><input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required></td>
        </tr>
        <tr>
            <td>NIK</td>
            <td><input type="text" name="nik" value="<?php echo htmlspecialchars($data['nik']); ?>" required></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>
                <select name="jenis_kelamin" required>
                    <option value="Laki-laki" <?php if ($data['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                    <option value="Perempuan" <?php if ($data['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><textarea name="alamat" required><?php echo htmlspecialchars($data['alamat']); ?></textarea></td>
        </tr>
        <tr>
            <td>Nomor HP</td>
            <td><input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp']); ?>" required></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required></td>
        </tr>
        <tr>
            <td>Jenis Keanggotaan</td>
            <td>
                <select name="jenis_keanggotaan" required>
                    <option value="Pelajar" <?php if ($data['jenis_keanggotaan'] == 'Pelajar') echo 'selected'; ?>>Pelajar</option>
                    <option value="Mahasiswa" <?php if ($data['jenis_keanggotaan'] == 'Mahasiswa') echo 'selected'; ?>>Mahasiswa</option>
                    <option value="Umum" <?php if ($data['jenis_keanggotaan'] == 'Umum') echo 'selected'; ?>>Umum</option>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="Perpustakaan.php">Batal</a>
            </td>
        </tr>
    </table>
</form>
