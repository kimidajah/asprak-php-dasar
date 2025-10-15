<?php
$karyawan = array(
    "Budi" => 2000,
    "Ani" => 3000,
    "Cali" => 3500,
    "Deden" => 2300
);

echo "Menampilkan isi array dengan foreach <br>";
foreach($karyawan as $nama => $gaji){
    echo "Besar gaji $nama = $gaji <br>";
}
?>
