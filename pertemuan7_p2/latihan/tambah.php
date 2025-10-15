<?php
// Koneksi ke database
// $koneksi = mysqli_connect("localhost", "root", "", "latihandb");

require 'functions.php';

// cek apakah tombol submit sudah ditekan atau belum
if (isset($_POST["submit"])) {
    // cek apakah data berhasil diinput atau tidak
    if (tambah($_POST) > 0) { // $_POST ditangkap oleh $data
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

    <form action="" method="post">
        <ul>
            <li><label for="nidn">NIDN:</label> <input type="text" name="nidn" id="nidn" required></li>
            <li><label for="nama">Nama:</label> <input type="text" name="nama" id="nama" required></li>
            <li><label for="email">Email:</label> <input type="email" name="email" id="email" required></li>
            <li><label for="prodi">Prodi:</label> <input type="text" name="prodi" id="prodi" required></li>
            <li><label for="foto">Foto (URL):</label> <input type="text" name="foto" id="foto"></li>
            <li><button type="submit" name="submit">Tambah</button></li>
        </ul>
    </form>

    <br>
    <a href="index.php">← Kembali ke daftar dosen</a>
</body>
</html>
