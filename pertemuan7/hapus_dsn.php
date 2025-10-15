<?php
include "test_koneksi.php";

$NIDN = "12345";

$sql = "DELETE FROM dosen WHERE nidn='$NIDN'";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil dihapus";
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
