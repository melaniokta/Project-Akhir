<?php
session_start();
include "koneksi.php";
$id_prodi = $_GET['id_prodi'];
$query    = mysqli_query($koneksi, "SELECT * FROM prodi WHERE id_prodi='$id_prodi'");
$data     = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $kd_prodi   = $_POST['kd_prodi'];
    $nama_prodi = $_POST['nama_prodi'];
    mysqli_query($koneksi, "UPDATE prodi SET kd_prodi='$kd_prodi', nama_prodi='$nama_prodi' WHERE id_prodi='$id_prodi'");
    header("location: prodi.php?p=Data prodi berhasil diupdate!");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
<?php include "navigasi.php"; ?>
<div id="main">
<div class="container">
    <h2>EDIT DATA PRODI</h2>
    <hr>
    <form method="POST">
        <table>
            <tr>
                <td>Kode Prodi</td>
                <td><input type="text" name="kd_prodi" value="<?php echo $data['kd_prodi']; ?>" required></td>
            </tr>
            <tr>
                <td>Nama Prodi</td>
                <td><input type="text" name="nama_prodi" value="<?php echo $data['nama_prodi']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="update" class="submit">UPDATE</button>
                    <a href="prodi.php" class="batal">BATAL</a>
                </td>
            </tr>
        </table>
    </form>
</div>
</div>
</body>
</html>
