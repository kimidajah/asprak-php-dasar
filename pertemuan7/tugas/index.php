<?php
require 'koneksi.php';

// Tambah data
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $alias = $_POST['alias'];
    $kekuatan = $_POST['kekuatan'];
    $asal = $_POST['asal'];
    $tim = $_POST['tim'];
    $tahun = $_POST['tahun'];
    $gambar = $_POST['gambar'];

    $query = "INSERT INTO superhero (nama, alias, kekuatan, asal, tim, tahun_muncul, gambar)
              VALUES ('$nama', '$alias', '$kekuatan', '$asal', '$tim', $tahun, '$gambar')";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM superhero WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Edit data
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alias = $_POST['alias'];
    $kekuatan = $_POST['kekuatan'];
    $asal = $_POST['asal'];
    $tim = $_POST['tim'];
    $tahun = $_POST['tahun'];
    $gambar = $_POST['gambar'];

    $query = "UPDATE superhero SET 
              nama='$nama', alias='$alias', kekuatan='$kekuatan',
              asal='$asal', tim='$tim', tahun_muncul=$tahun, gambar='$gambar'
              WHERE id = $id";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}

// Ambil semua data
$result = mysqli_query($conn, "SELECT * FROM superhero");

// Ambil data edit (jika ada)
$editData = null;
if (isset($_GET['edit'])) {
    $idEdit = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM superhero WHERE id = $idEdit"));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Superhero</title>
</head>
<body>
    <h1>Daftar Superhero</h1>

    <form method="post">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <input type="text" name="nama" placeholder="Nama" required value="<?= $editData['nama'] ?? '' ?>">
        <input type="text" name="alias" placeholder="Alias" required value="<?= $editData['alias'] ?? '' ?>">
        <input type="text" name="kekuatan" placeholder="Kekuatan" required value="<?= $editData['kekuatan'] ?? '' ?>">
        <input type="text" name="asal" placeholder="Asal" required value="<?= $editData['asal'] ?? '' ?>">
        <input type="text" name="tim" placeholder="Tim" required value="<?= $editData['tim'] ?? '' ?>">
        <input type="number" name="tahun" placeholder="Tahun Muncul" required value="<?= $editData['tahun_muncul'] ?? '' ?>">
        <input type="text" name="gambar" placeholder="Nama File Gambar" value="<?= $editData['gambar'] ?? '' ?>">
        <button type="submit" name="<?= $editData ? 'edit' : 'tambah' ?>">
            <?= $editData ? 'Update' : 'Tambah' ?>
        </button>
    </form>

    <hr>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alias</th>
            <th>Kekuatan</th>
            <th>Asal</th>
            <th>Tim</th>
            <th>Tahun</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['alias'] ?></td>
            <td><?= $row['kekuatan'] ?></td>
            <td><?= $row['asal'] ?></td>
            <td><?= $row['tim'] ?></td>
            <td><?= $row['tahun_muncul'] ?></td>
            <td><img src="img/<?= $row['gambar'] ?>" width="50"></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
