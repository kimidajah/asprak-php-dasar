<?php
// Koneksi ke database
include 'functions.php'; 
session_start();

if (!isset($_SESSION["login"]) ){
    header("Location: login.php");
    exit;
}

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
    <a href="../login_tugas/logout.php">Logout</a>

    <h1>Daftar Dosen</h1>

<!-- Input pencarian -->
<label for="search">Cari Dosen:</label>
<input type="text" id="search" placeholder="Nama..." size="20">
<input type="text" id="nidn" placeholder="Cari NIDN..." size="20">
<select id="prodi">
    <option value="">Pilih Prodi(default) </option>
    <?php
    $queryProdi = "SELECT DISTINCT prodi FROM dosen";
    $resultProdi = $conn->query($queryProdi);
    while ($rowProdi = $resultProdi->fetch_assoc()) {
        echo "<option value='".htmlspecialchars($rowProdi["prodi"])."'>".htmlspecialchars($rowProdi["prodi"])."</option>";
    }
    ?>
</select>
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
                    echo "<td>" . htmlspecialchars($row["nidn"]) . "</td>";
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
document.getElementById('search').addEventListener('keyup', fetchData);
document.getElementById('nidn').addEventListener('keyup', fetchData);
document.getElementById('prodi').addEventListener('change', fetchData);

function fetchData() {
    const keyword = document.getElementById('search').value;
    const nidn = document.getElementById('nidn').value;
    const prodi = document.getElementById('prodi').value;

    const xhr = new XMLHttpRequest();
    xhr.open('GET', `search.php?keyword=${encodeURIComponent(keyword)}&nidn=${encodeURIComponent(nidn)}&prodi=${encodeURIComponent(prodi)}`, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('tabel-dosen').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

    </script>
</body>
</html>

<?php
// Tutup koneksi
$conn->close();
?>
