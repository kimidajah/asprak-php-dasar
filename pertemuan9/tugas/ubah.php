<?php
require 'functions.php';

$id = $_GET["id"];
$dsn = query("SELECT * FROM dosen WHERE id = $id")[0];

// Cek apakah tombol submit ditekan
if (isset($_POST["submit"])) {
    // Cek apakah ada foto baru yang diunggah
    if ($_FILES["foto"]["error"] === 4) {
        $_POST["foto"] = $dsn["foto"]; // Gunakan foto lama jika tidak ada unggahan baru
    } else {
        // Hapus foto lama dari server
        if (file_exists($dsn["foto"])) {
            unlink($dsn["foto"]);
        }
        $_POST["foto"] = upload(); // Unggah foto baru
    }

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
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $dsn["id"]; ?>">
        <ul>
            <li>
                <label for="nidn">NIDN:</label>
                <input type="text" name="nidn" id="nidn" required value="<?= htmlspecialchars($dsn["NIDN"]); ?>">
            </li>
            <li>
                <label for="nama">Nama:</label>
                <input type="text" name="nama" id="nama" required value="<?= htmlspecialchars($dsn["nama"]); ?>">
            </li>
            <li>
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" required value="<?= htmlspecialchars($dsn["email"]); ?>">
            </li>
            <li>
                <label for="prodi">Prodi:</label>
                <input type="text" name="prodi" id="prodi" required value="<?= htmlspecialchars($dsn["prodi"]); ?>">
            </li>
            <li>
                <label for="foto">Foto Lama:</label><br>
                <img src="<?= htmlspecialchars($dsn["foto"]); ?>" width="100"><br><br>

                <label for="foto">Unggah Foto Baru:</label>
                <input type="file" name="foto" id="foto">
            </li>
            <li>
                <button type="submit" name="submit">Ubah</button>
            </li>
        </ul>
    </form>
</body>
</html>
