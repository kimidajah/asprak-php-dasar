<?php
require '../functions.php';

$id = $_GET["id"]; // id_mahasiswa

if (isset($_POST["submit"])) {
    if (tambahKRS($_POST)) {
        echo "<script>alert('Mata kuliah berhasil ditambahkan!'); document.location.href = '../mahasiswa/index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan mata kuliah.');</script>";
    }
}
?>

<h1>Tambah KRS</h1>
<form action="" method="post">
    <input type="hidden" name="id_mahasiswa" value="<?= $id; ?>">
    Kode MK: <input type="text" name="kode_mk" required><br>
    Nama MK: <input type="text" name="nama_mk" required><br>
    Semester: <input type="text" name="semester" required><br>
    <button type="submit" name="submit">Tambah</button>
</form>
