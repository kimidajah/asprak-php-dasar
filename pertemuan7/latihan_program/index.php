<?php
require 'functions.php';
$dosen = query("SELECT * FROM dosen");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>latihan_program</title>
</head>
<body>
    <h1>Daftar Dosen</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>NIDN</th>
            <th>Email</th>
            <th>Prodi</th>
        </tr>
        <?php $i = 1; ?>
        <?php foreach ($dosen as $row): ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
                <a href="">ubah</a>
                <a href="">hapus</a>
            </td>
            <td><img src="img/<?php echo $row["foto"]; ?>" width="50"></td>
            <td><?= $row["nama"]; ?></td>
            <td><?= $row["NIDN"]; ?></td>
            <td><?= $row["email"]; ?></td>
            <td><?= $row["prodi"]; ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</body>

</html>