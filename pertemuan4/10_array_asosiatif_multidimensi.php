<?php
//array_asosiatif_multidimensi.php
$dosen = [
    [
        "nama" => "Daisy",
        "NIDN" => "0417069005",
        "Prodi" => "Teknik Informatika",
        "email" => "daisy@gmail.com"
    ],
    [
        "nama" => "Lala",
        "NIDN" => "0423209005",
        "Prodi" => "Teknik Elektro",
        "email" => "lala@gmail.com"
    ],
    [
        "nama" => "Poppy",
        "NIDN" => "0412299005",
        "Prodi" => "Teknik Industri",
        "email" => "poppy@gmail.com",
        "hobby" => ["melukis", "traveling", "membaca"]
    ]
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
    <ul>
        <li> Nama : <?= $dosen[0]["nama"]; ?></li>
        <li> Nama : <?= $dosen[1]["Prodi"]; ?></li>
        <li> Nama : <?= $dosen[2]["nama"]; ?></li>
        <li> Hobby : <?= $dosen[2]["hobby"][1]; ?></li>
        <li> Hobby : <?= $dosen[2]["hobby"][2]; ?></li>
    </ul>
</body>

</html>
