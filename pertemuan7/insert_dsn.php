<?php
include "test_koneksi.php";

$NIDN = "12345";
$nama = "DEWI ZIDAN";
$email = "mzidan@gmail.com";
$prodi = "Teknik Informatika";
$foto = "zidan.jpg";

$sql = "INSERT INTO dosen (nama, NIDN, email, prodi, foto) VALUES ('$nama', '$NIDN', '$email', '$prodi', '$foto')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>
