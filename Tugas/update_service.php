
<?php
include 'koneksi.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $tanggal_service = $_POST['tanggal_service'];
    $keluhan = $_POST['keluhan'];

    $query = "UPDATE service_motor SET
    nama = ?, no_hp = ?, tanggal_service = ?,
    keluhan = ?
    WHERE id = ?";

    $stmt = mysqli_prepare($host, $query);

    mysqli_stmt_bind_param(
        $stmt, "ssssi",
        $nama, $no_hp, $jenis_motor, $no_polisi,
        $tanggal_service, $keluhan, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("location:Servicedata.php");
        exit;
    } else {
        echo "Data gagal diperbarui: " . mysqli_error($host);
    }
}

$query = mysqli_prepare($host, "SELECT * FROM service_motor WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<h2>EDIT DATA SERVICE MOTOR</h2>

<form method="POST">
    <table>
        <tr>
            <td>Nama Pemilik</td>
            <td><input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required></td>
        </tr>
        <tr>
            <td>Nomor HP</td>
            <td><input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp']); ?>" required></td>
        </tr>
        <tr>
            <td>Tanggal Service</td>
            <td><input type="date" name="tanggal_service" value="<?php echo htmlspecialchars($data['tanggal_service']); ?>" required></td>
        </tr>

        <tr>
            <td>Keluhan</td>
            <td><textarea name="keluhan" required><?php echo htmlspecialchars($data['keluhan']); ?></textarea></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="Servicedata.php">Batal</a>
            </td>
        </tr>
    </table>
</form>
