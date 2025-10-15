<?php
$siswa = array(
    "nama" => "Rina",
    "kelas" => "11B",
    "nilai" => 92
);

// Buat kode PHP untuk menampilkan semua isi array, kecuali data kelas.
foreach ($siswa as $key => $value) {
    if ($key != "kelas") {
        echo $key . ": " . $value . "<br>";
    }
}

?>
