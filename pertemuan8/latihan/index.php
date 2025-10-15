<?php
// Koneksi ke database
include 'functions.php'; 

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
</head>
<body>
<!-- Input pencarian -->
<h1>Daftar Dosen</h1>

<input type="text" id="search" placeholder="Cari dosen berdasarkan Nama" size="40">
<br><br>

    <!-- Tabel Dosen -->
    <div id="tabel-dosen">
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
            $sql = "SELECT * FROM dosen";
            $result = $conn->query($sql);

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
    </div>

    <br>
    <a href="tambah.php">+ Tambah Data Dosen</a>

<script>
    document.getElementById('search').addEventListener('keyup', function() {
        const keyword = this.value;

        // Buat objek AJAX
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'search.php?keyword=' + encodeURIComponent(keyword), true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                // Ganti isi div dengan hasil pencarian
                document.getElementById('tabel-dosen').innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    });
</script>

</body>
</html>

<?php
// Tutup koneksi
$conn->close();
?>
