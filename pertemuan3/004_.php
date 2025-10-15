<?php
// Data mahasiswa disimpan dalam array asosiatif
$mahasiswa = array(
    array(
        'nim' => '202201001',
        'nama' => 'Ahmad Fauzi',
        'prodi' => 'Informatika'
    ),
    array(
        'nim' => '202201002',
        'nama' => 'Siti Aminah',
        'prodi' => 'Sistem Informasi'
    ),
    array(
        'nim' => '202201003',
        'nama' => 'Budi Santoso',
        'prodi' => 'Teknik Komputer'
    )
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #ccc;
        }
    </style>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
        </tr>
        <?php
        foreach ($mahasiswa as $data) {
            echo "<tr>";
            echo "<td>{$data['nim']}</td>";
            echo "<td>{$data['nama']}</td>";
            echo "<td>{$data['prodi']}</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
