<?php
$siswa = array(
    array(
        "nama" => "Budi",
        "kelas" => "10A",
        "nilai" => 85
    ),
    array(
        "nama" => "Siti",
        "kelas" => "10B",
        "nilai" => 92
    ),
    array(
        "nama" => "Tono",
        "kelas" => "10C",
        "nilai" => 78
    )
);
// Tampilkan nilai milik Siti
echo $siswa[1]["nilai"]; // Output: 92

?>
