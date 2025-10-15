<?php
require 'functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST, $_FILES) > 0) {
        echo "<script>
                alert('Data berhasil diinput');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal diinput');
                document.location.href = 'index.php';
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Dosen</title>
</head>
<body>
    <h1>Tambah Data Dosen</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li><label for="nidn">NIDN:</label> <input type="text" name="nidn" id="nidn" required></li>
            <li><label for="nama">Nama:</label> <input type="text" name="nama" id="nama" required></li>
            <li><label for="email">Email:</label> <input type="email" name="email" id="email" required></li>
            <li><label for="prodi">Prodi:</label> <input type="text" name="prodi" id="prodi" required></li>
            <li><label for="foto">Foto:</label> <input type="file" name="foto" id="foto"></li>
            <li><button type="submit" name="submit">Tambah</button></li>
        </ul>
    </form>

    <br>
    <a href="index.php">← Kembali ke daftar dosen</a>
</body>
</html>
