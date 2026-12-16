
<?php
include 'koneksi.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $keluhan = $_POST['keluhan'];

    $query = "UPDATE klinik SET
    nama = ?, jenis_kelamin = ?,
    tanggal_lahir = ?, alamat = ?,
    no_hp = ?, keluhan = ?
    WHERE id = ?";

    $stmt = mysqli_prepare($host, $query);

    mysqli_stmt_bind_param(
        $stmt, "ssssssi",
        $nama, $jenis_kelamin, $tanggal_lahir,
        $alamat, $no_hp, $keluhan, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("location:klinikdata.php");
        exit;
    } else {
        echo "Data gagal diperbarui: " . mysqli_error($host);
    }
}

$query = mysqli_prepare($host, "SELECT * FROM klinik WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<h2>EDIT DATA PASIEN KLINIK</h2>

<form method="POST">
    <table>
        <tr>
            <td>Nama Lengkap</td>
            <td><input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required></td>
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
            <td>Tanggal Lahir</td>
            <td><input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($data['tanggal_lahir']); ?>" required></td>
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
            <td>Keluhan</td>
            <td><textarea name="keluhan" required><?php echo htmlspecialchars($data['keluhan']); ?></textarea></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="Klinikdata.php">Batal</a>
            </td>
        </tr>
    </table>
</form>
