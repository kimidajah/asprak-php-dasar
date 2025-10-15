<?php
require '../functions.php';

if (isset($_POST["submit"])) {
    if (tambah($_POST)) {
        echo "<script>alert('Data berhasil ditambahkan!'); document.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan!');</script>";
    }
}
?>

<h1>Tambah Data Mahasiswa</h1>
<form action="" method="post">
    NIM: <input type="text" name="nim" required><br>
    Nama: <input type="text" name="nama" required><br>
    Jurusan: <input type="text" name="jurusan" required><br>
    <button type="submit" name="submit">Tambah</button>
</form>
