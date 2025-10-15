<!DOCTYPE html>
<html>
<head>
    <title>Form Input</title>
</head>
<body>

<h2>Form Input Nama dan Usia</h2>

<form method="post" action="">
    Nama: <input type="text" name="nama"><br><br>
    Usia: <input type="number" name="usia"><br><br>
    <input type="submit" name="submit" value="Kirim">
</form>

<?php
// Cek apakah tombol submit ditekan
if (isset($_POST['submit'])) {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $usia = $_POST['usia'];

    // Tampilkan hasil
    echo "<h3>Data yang Anda masukkan:</h3>";
    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "Usia: " . htmlspecialchars($usia) . " tahun";
}
?>

</body>
</html>
