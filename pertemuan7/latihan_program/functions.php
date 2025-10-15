<?php
//koneksi ke db
$conn = mysqli_connect("localhost", "root", "", "latihandb");

function query($query){
    global $conn; //mengacu pada $conn baris 3
    $result = mysqli_query($conn, $query); //ini adalah lemarnya
    $rows = []; //wadah kosong
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row; //menambahkan elemen baru dari row di akhir array
    }
    return $rows; //rows sdh bentuk array asosiatif
}
?>
