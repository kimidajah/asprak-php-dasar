<?php
// array_buku.php

$buku = array(
    'judul' => 'Pemrograman Web dengan PHP',
    'penulis' => 'Budi Santoso',
    'tahun_terbit' => 2022
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>
    <p><strong>Judul:</strong> <?php echo $buku['judul']; ?></p>
    <p><strong>Penulis:</strong> <?php echo $buku['penulis']; ?></p>
    <p><strong>Tahun Terbit:</strong> <?php echo $buku['tahun_terbit']; ?></p>
</body>
</html>
