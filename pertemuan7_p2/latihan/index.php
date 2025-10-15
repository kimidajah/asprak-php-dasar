<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "latihandb");

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari tabel dosen
$sql = "SELECT * FROM dosen";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
</head>
<body>
    <h1>Daftar Dosen</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>NIDN</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Prodi</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["NIDN"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["prodi"]) . "</td>";
                echo "<td><img src='" . htmlspecialchars($row["foto"]) . "' width='100'></td>";
                echo "<td>
                        <a href='ubah.php?id=" . $row["id"] . "'>Ubah</a> |
                        <a href='hapus.php?id=" . $row["id"] . "' onclick=\"return confirm('Anda ingin menghapus data ini?');\">Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Tidak ada data.</td></tr>";
        }
        ?>
    </table>

    <br>
    <a href="tambah.php">+ Tambah Data Dosen</a>
</body>
</html>

<?php
// Tutup koneksi
$conn->close();
?>
