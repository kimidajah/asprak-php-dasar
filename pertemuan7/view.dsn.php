<?php
include "test_koneksi.php";

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM dosen";
$result = mysqli_query($conn, $sql);

// Periksa apakah query berhasil
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "NIDN: " . htmlspecialchars($row['NIDN']) . "<br>";
        echo "Nama: " . htmlspecialchars($row['nama']) . "<br>";
        echo "Email: " . htmlspecialchars($row['email']) . "<br>";
        echo "Program Studi: " . htmlspecialchars($row['prodi']) . "<br><br>";
    }
    mysqli_free_result($result);
} else {
    echo "Terjadi kesalahan dalam eksekusi query: " . mysqli_error($conn);
}

// Tutup koneksi
mysqli_close($conn);
?>
