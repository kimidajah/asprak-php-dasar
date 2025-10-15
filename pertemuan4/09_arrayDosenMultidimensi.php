<?php
//array_dosen_multidimensi.php
$dosen = [
    ["Aila", "0417069005", "Teknik Informatika", "ailagema@umbandung.ac.id"],
    ["Dianti", "0400049101", "Teknik Elektro", "diantieka@umbandung.ac.id"]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>

<body>
    <h1> Daftar Dosen </h1>

    <?php foreach($dosen as $dsn): ?>
        <ul>
            <li> Nama  : <?= $dsn[0]; ?></li>
            <li> NIDN  : <?= $dsn[1]; ?></li>
            <li> Prodi : <?= $dsn[2]; ?></li>
            <li> Email : <?= $dsn[3]; ?></li>
        </ul>
    <?php endforeach; ?>

</body>

</html>
