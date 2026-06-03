<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "penilaian_melani";
$koneksi = mysqli_connect($host, $username, $password);

if ($koneksi) {
    $pilih_db = mysqli_select_db($koneksi, $database);
    if (!$pilih_db) {
        echo "Koneksi Gagal, periksa nama database!";
    }
} else {
    echo "Koneksi Gagal, periksa XAMPP!";
}
?>