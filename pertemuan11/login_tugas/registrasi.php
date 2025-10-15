<?php
require 'functions.php'; // Memanggil file berisi fungsi, termasuk fungsi 'registrasi'

if (isset($_POST["tbl_register"])) {
    if (registrasi($_POST) > 0) {
        echo "<script>
                alert('User berhasil ditambahkan');
                document.location.href = 'login.php'; // redirect opsional
              </script>";
    } else {
        echo "Gagal daftar.<br>";
        echo mysqli_error($conn); // Pastikan $conn sudah didefinisikan di functions.php
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
</head>
<body>
    <h2>Form Registrasi</h2>
    <form action="" method="post">
        <ul>
            <li>
                <label for="username">Nama:</label>
                <input type="text" name="username" id="username" required>
            </li>
            <li>
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </li>
            <li>
                <label for="password2">Konfirmasi Password:</label>
                <input type="password" name="password2" id="password2" required>
            </li>
            <li>
                <button type="submit" name="tbl_register">Register</button>
            </li>
        </ul>
    </form>
    <a href="login.php">login
</html>
