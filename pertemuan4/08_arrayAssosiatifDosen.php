<?php
//array_asosiatif_dosen.php
$dosen = array(
    "nama" => "Ririn Gema Febriani",
    "NIDN" => "0417069005",
    "Prodi" => "Teknik Informatika",
    "email" => "rgf@umbandung.ac.id"
);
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
    <ul>
        <li> Nama : <?= $dosen["nama"]; ?></li>
        <li> Nama : <?= $dosen["NIDN"]; ?></li>
        <li> Nama : <?= $dosen["Prodi"]; ?></li>
        <li> Hobby : <?= $dosen["email"]; ?></li>
    </ul>
</body>

</html>
