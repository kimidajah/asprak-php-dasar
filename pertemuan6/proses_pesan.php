<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST['nama'];
    $menu = $_POST['menu'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $total = $harga * $jumlah;

    echo "<h2>Detail Pesanan</h2>";
    echo "Nama: <b>$nama</b><br>";
    echo "Menu: <b>$menu</b><br>";
    echo "Harga per Porsi: <b>Rp " . number_format($harga, 0, ',', '.') . "</b><br>";
    echo "Jumlah: <b>$jumlah</b><br>";
    echo "Total yang kamu bayar: <b>Rp " . number_format($total, 0, ',', '.') . "</b><br>";
    echo "<br><i>Pesanan Anda telah berhasil diproses.</i>";
    echo "<br><a href='form_pesan.php'>Kembali ke Form Pesan</a>";
}
?>
