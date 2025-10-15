<?php
require '../functions.php';

$id = $_GET["id"];
$mhs = query("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id")[0];

if (isset($_POST["submit"])) {
    if (ubah($_POST)) {
        echo "<script>alert('Data berhasil diubah!'); document.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah!');</script>";
    }
}
?>

<h1>Ubah Data Mahasiswa</h1>
<form action="" method="post">
    <input type="hidden" name="id" value="<?= $mhs["id_mahasiswa"]; ?>">
    NIM: <input type="text" name="nim" value="<?= $mhs["nim"]; ?>" required><br>
    Nama: <input type="text" name="nama" value="<?= $mhs["nama"]; ?>" required><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $mhs["jurusan"]; ?>" required><br>
    <button type="submit" name="submit">Ubah</button>
</form>
