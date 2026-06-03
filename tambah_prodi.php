<?php
session_start();
include "koneksi.php";
$error = "";

if (isset($_POST['simpan'])) {
    $kd_prodi   = $_POST['kd_prodi'];
    $nama_prodi = $_POST['nama_prodi'];

    $cek = mysqli_query($koneksi, "SELECT * FROM prodi WHERE kd_prodi='$kd_prodi'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Kode Prodi sudah digunakan!";
    } else {
        mysqli_query($koneksi, "INSERT INTO prodi VALUES (NULL, '$kd_prodi', '$nama_prodi')");
        header("location: prodi.php?p=Data prodi berhasil ditambahkan!");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
<?php include "navigasi.php"; ?>
<div id="main">
<div class="container">
    <h2>TAMBAH DATA PRODI</h2>
    <hr>
    <?php if ($error != "") echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        <table>
            <tr>
                <td>Kode Prodi</td>
                <td><input type="text" name="kd_prodi" required></td>
            </tr>
            <tr>
                <td>Nama Prodi</td>
                <td><input type="text" name="nama_prodi" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="simpan" class="submit">SIMPAN</button>
                    <a href="prodi.php" class="batal">BATAL</a>
                </td>
            </tr>
        </table>
    </form>
</div>
</div>
</body>
</html>
