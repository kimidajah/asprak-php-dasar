<!DOCTYPE html>
<html>
<head>
    <title>Form Input (GET)</title>
</head>
<body>

<h2>Form Input Nama dan Usia (GET)</h2>

<form method="get" action="">
    Nama: <input type="text" name="nama"><br><br>
    Usia: <input type="number" name="usia"><br><br>
    <input type="submit" name="submit" value="Kirim">
</form>

<?php
// Cek apakah tombol submit ditekan (via GET)
if (isset($_GET['submit'])) {
    $nama = $_GET['nama'];
    $usia = $_GET['usia'];

    echo "<h3>Data dari URL:</h3>";
    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "Usia: " . htmlspecialchars($usia) . " tahun";
}
?>

</body>
</html>
