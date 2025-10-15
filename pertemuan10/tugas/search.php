<?php
require 'functions.php';

$keyword = $_GET['keyword'] ?? '';
$nidn = $_GET['nidn'] ?? '';
$prodi = $_GET['prodi'] ?? '';

$sql = "SELECT * FROM dosen WHERE 1=1";

if (!empty($keyword)) {
    $sql .= " AND (nama LIKE '%$keyword%' OR email LIKE '%$keyword%')";
}

if (!empty($nidn)) {
    $sql .= " AND nidn LIKE '%$nidn%'";
}

if (!empty($prodi)) {
    $sql .= " AND prodi = '$prodi'";
}

$result = $conn->query($sql);

?>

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
        echo "<tr><td colspan='6'>Data tidak ditemukan.</td></tr>";
    }
    ?>
</table>
