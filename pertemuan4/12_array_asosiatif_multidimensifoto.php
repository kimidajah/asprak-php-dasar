<?php
//array_asosiatif_multidimensifoto.php
$dosen = [
    ["nama" => "Chyntia Nurul",
    "NIDN" => "0417069005",
    "Prodi" => "Teknik Informatika",
    "email" => "chynur@umbandung.ac.id",
    "foto" => "logo_umb.png"
    ],
    ["nama" => "Ihsan Badarudin",
    "NIDN" => "0423029005",
    "Prodi" => "Teknik Elektro",
    "email" => "ihsan@umbandung.ac.id",
    "foto" => "logo_umm.png"
    ],
    ["nama" => "Alisha Elizabeth",
    "NIDN" => "0412029095",
    "email" => "alisha@umbandung.ac.id",
    "Prodi" => "Teknik Industri",
    "foto" => "logo_umy.jpeg"
    ],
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
    <h1>Daftar Dosen</h1>
    <?php foreach($dosen as $dsn) : ?>
    <ul>
        <li><img src="picture/<?= $dsn["foto"]; ?>" style="width: 150px; height: 150px; object-fit: cover;"></li>
        <li> Nama : <?= $dsn["nama"]; ?></li>
        <li> NIDN : <?= $dsn["NIDN"]; ?></li>
        <li> Prodi : <?= $dsn["Prodi"]; ?></li>
        <li> Email : <?= $dsn["email"]; ?></li>
    </ul>
    <?php endforeach; ?>
</body>

</html>
