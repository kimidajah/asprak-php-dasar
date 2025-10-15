<!-- proses08.php -->
<?php
if (isset($_POST['pilih'])) {
    $film = $_POST['film'];
    echo "<h2>Film Kartun Favorit Anda adalah</h2>"
        . "<font color='blue'><b>$film</b></font>";
}
?>
