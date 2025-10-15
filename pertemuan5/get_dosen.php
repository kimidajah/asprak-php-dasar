<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dosen</title>
    <style>
        img.foto-dosen {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <h1>Detail Dosen</h1>
    <ul>
        <li><img class="foto-dosen" src="img/<?= $_GET['foto']; ?>" alt="<?= $_GET['nama']; ?>"></li>
        <li><?= $_GET['nama']; ?></li>
        <li><?= $_GET['NIDN']; ?></li>
        <li><?= $_GET['Prodi']; ?></li>
        <li><?= $_GET['email']; ?></li>
    </ul>
    <a href="method_get.php">Kembali ke daftar dosen</a>
</body>
</html>
