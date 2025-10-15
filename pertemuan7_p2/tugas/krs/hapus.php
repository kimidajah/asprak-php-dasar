<?php
require '../functions.php';

$id_krs = $_GET["id"];
if (hapusKRS($id_krs)) {
    echo "<script>alert('KRS berhasil dihapus!'); document.location.href = '../mahasiswa/index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus KRS!'); document.location.href = '../mahasiswa/index.php';</script>";
}
?>
