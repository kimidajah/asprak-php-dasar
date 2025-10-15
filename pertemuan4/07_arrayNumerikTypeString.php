<?php
//array_dosen.php
$dosen = ["Anisa Nurfitri","0417069005","Teknik Informatika","anisaa@gmail.com"];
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
        <li>Nama : <?php echo $dosen[0]; ?></li>
        <li>NIDN : <?= $dosen[1]; ?></li>
        <li>Prodi : <?= $dosen[2]; ?></li>
        <li>Email : <?= $dosen[3]; ?></li>
    </ul>
</body>

</html>
