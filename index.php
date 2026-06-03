<?php
session_start();
$_SESSION['login'] = false;
$pesan = isset($_GET['p']) ? $_GET['p'] : "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Manajemen Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>PANEL LOGIN</h1>
    <hr>
    <?php if ($pesan != "") echo "<p style='color:red'>$pesan</p>"; ?>
    <form action="cek_login.php" method="POST">
        <div class="form-control">
            <input type="text" name="user" placeholder="Masukan username" required>
        </div>
        <div class="form-control">
            <input type="password" name="pass" placeholder="Masukan password" required>
        </div>
        <div class="form-control">
            <button type="submit">LOGIN</button>
        </div>
    </form>
</div>
</body>
</html>
