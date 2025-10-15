<?php
// method_get.php
$dosen = [
    [
        "nama" => "Chyntia Nurul",
        "NIDN" => "0417069005",
        "Prodi" => "Teknik Informatika",
        "email" => "chynur@umbandung.ac.id",
        "foto" => "logo_umb.png"
    ],
    [
        "nama" => "Ihsan Badarudin",
        "NIDN" => "0423029005",
        "Prodi" => "Teknik Elektro",
        "email" => "ihsan@umbandung.ac.id",
        "foto" => "logo_umm.png"
    ],
    [
        "nama" => "Alisha Elizabeth",
        "NIDN" => "0412029005",
        "Prodi" => "Teknik Industri",
        "email" => "alisha@umbandung.ac.id",
        "foto" => "logo_umy.jpeg"
    ]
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
    <h1>Daftar Dosen</h1>
    <ul>
        <?php foreach($dosen as $dsn) : ?>
        <li>
            <a href="get_dosen.php?nama=<?= urlencode($dsn["nama"]); ?>&NIDN=<?= urlencode($dsn["NIDN"]); ?>&Prodi=<?= urlencode($dsn["Prodi"]); ?>&email=<?= urlencode($dsn["email"]); ?>&foto=<?= urlencode($dsn["foto"]); ?>">
                <?= $dsn["nama"]; ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
