<?php
//array_aso_multi_2.php
echo "<b> membuat array 2 dimensi yang berisi array asosiatif </b><br>";
$buku = [
    [
        "judul" => "Belajar PHP & MySQL untuk Pemula",
        "penerbit" => "Andi Jogjakarta"
    ],
    [
        "judul" => "Tutorial PHP dari Nol hingga Mahir",
        "penerbit" => "CV. Cerdas Mandiri"
    ],
    [
        "judul" => "Membuat Aplikasi Web dengan PHP",
        "penerbit" => "INFORMATIKA"
    ]
];

// menampilkan array
foreach($buku as $bk){
    echo "<h2>".$bk["judul"]."</h2>";
    echo "<p>".$bk["penerbit"]."<p>";
    echo "<hr>";
}
?>
