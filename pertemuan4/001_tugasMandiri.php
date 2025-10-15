<?php
// array_asosiatif_multidimensi_table.php
$dosen = [
    [
        "nama" => "Chyntia Nurul",
        "NIDN" => "0417069005",
        "Prodi" => "Teknik Informatika",
        "email" => "chynur@umbandung.ac.id"
    ],
    [
        "nama" => "Ihsan Badarudin",
        "NIDN" => "0423029005",
        "Prodi" => "Teknik Elektro",
        "email" => "ihsan@umbandung.ac.id"
    ],
    [
        "nama" => "Alisha Elizabeth",
        "NIDN" => "0412029095",
        "Prodi" => "Teknik Industri",
        "email" => "alisha@umbandung.ac.id"
    ],
    [
        "nama" => "Muhamad Hilman Nur Hakim",
        "NIDN" => "220102050",
        "Prodi" => "Teknik Informatika",
        "email" => "hilman1152368@gmail.com"
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Dosen</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9f9;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: #fff;
        }

        th, td {
            padding: 12px 20px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #2c3e50;
            color: #fff;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        @media (max-width: 768px) {
            table {
                width: 100%;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <h1>Daftar Dosen</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIDN</th>
                <th>Prodi</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dosen as $index => $dsn): ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= $dsn["nama"]; ?></td>
                <td><?= $dsn["NIDN"]; ?></td>
                <td><?= $dsn["Prodi"]; ?></td>
                <td><?= $dsn["email"]; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
