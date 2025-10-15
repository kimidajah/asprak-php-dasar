<?php
//array_asosiatif_multidimensi_2.php
$dosen = [
    [
        "nama" => "Ahmad",
        "NIDN" => "0417069005",
        "Prodi" => "Teknik Informatika",
        "email" => "ahmad@umbandung.ac.id"
    ],
    [
        "nama" => "Sandy",
        "NIDN" => "0423029005",
        "Prodi" => "Teknik Elektro",
        "email" => "sandy@umbandung.ac.id"
    ],
    [
        "nama" => "Alisha",
        "NIDN" => "0423029005",
        "email" => "alisha@umbandung.ac.id",
        "Prodi" => "Teknik Insdustri"
    ],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dosen</title>
</head>

<body>
    <h1> Daftar Dosen </h1>
    <?php foreach($dosen as $dsn) : ?>
    <ul>
        <li> Nama : <?= $dsn["nama"]; ?></li>
        <li> NIDN : <?= $dsn["NIDN"]; ?></li>
        <li> Prodi : <?= $dsn["Prodi"]; ?></li>
        <li> Email : <?= $dsn["email"]; ?></li>
    </ul>
    <?php endforeach; ?>
</body>

</html>
