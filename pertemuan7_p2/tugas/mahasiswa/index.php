<?php
require '../functions.php';
$mahasiswa = query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa & KRS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h1, h2 {
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }

        .krs-list {
            background-color: #f9f9f9;
            padding: 10px 20px;
            margin-bottom: 20px;
            border-left: 4px solid #007BFF;
        }

        .krs-list h3 {
            margin-bottom: 5px;
        }

        .krs-list ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>

    <h1>Daftar Mahasiswa</h1>
    <p><a href="tambah.php">+ Tambah Mahasiswa</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php foreach ($mahasiswa as $mhs): ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $mhs["nim"]; ?></td>
                <td><?= $mhs["nama"]; ?></td>
                <td><?= $mhs["jurusan"]; ?></td>
                <td>
                    <a href="../krs/tambah.php?id=<?= $mhs["id_mahasiswa"]; ?>">Tambah KRS</a> |
                    <a href="ubah.php?id=<?= $mhs["id_mahasiswa"]; ?>">Ubah</a> |
                    <a href="hapus.php?id=<?= $mhs["id_mahasiswa"]; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Daftar KRS Mahasiswa</h2>

    <?php foreach ($mahasiswa as $mhs): ?>
        <div class="krs-list">
            <h3><?= $mhs["nama"]; ?> (<?= $mhs["nim"]; ?>)</h3>
            <ul>
                <?php
                $krs_list = getKRSByMahasiswa($mhs["id_mahasiswa"]);
                if (count($krs_list) > 0):
                    foreach ($krs_list as $krs):
                ?>
                    <li>
                        <?= $krs["nama_mk"]; ?> - Semester <?= $krs["semester"]; ?>
                        (<a href="../krs/hapus.php?id=<?= $krs["id_krs"]; ?>" onclick="return confirm('Hapus matkul ini?')">Hapus</a>)
                    </li>
                <?php
                    endforeach;
                else:
                    echo "<li><i>Belum ada mata kuliah diambil.</i></li>";
                endif;
                ?>
            </ul>
        </div>
    <?php endforeach; ?>

</body>
</html>
