<?php
require 'functions.php';

$id = $_GET["id"];
$dsn = query("SELECT * FROM dosen WHERE id = $id")[0]; // Ambil data dosen berdasarkan ID

// Cek apakah tombol submit sudah ditekan
if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "<script>
            alert('Data berhasil diubah');
            document.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diubah');
            document.location.href = 'index.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Dosen</title>
</head>
<body>
    <h1>Ubah Data Dosen</h1>
    <form action="" method="post">
        <input type="hidden" name="id" value="<?= $dsn["id"]; ?>">
        <ul>
            <li>
                <label for="nidn">NIDN:</label>
                <input type="text" name="nidn" id="nidn" required value="<?= $dsn["NIDN"]; ?>">
            </li>
            <li>
                <label for="nama">Nama:</label>
                <input type="text" name="nama" id="nama" required value="<?= $dsn["nama"]; ?>">
            </li>
            <li>
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" required value="<?= $dsn["email"]; ?>">
            </li>
            <li>
                <label for="prodi">Prodi:</label>
                <input type="text" name="prodi" id="prodi" required value="<?= $dsn["prodi"]; ?>">
            </li>
            <li>
                <label for="foto">Foto:</label>
                <input type="text" name="foto" id="foto" value="<?= $dsn["foto"]; ?>">
            </li>
            <li>
                <button type="submit" name="submit">Ubah</button>
            </li>
        </ul>
    </form>
</body>
</html>
