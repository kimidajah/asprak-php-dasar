<?php
$conn = mysqli_connect("localhost", "root", "", "latihandb");

function tambah($data) {
    global $conn;

    $nama  = $data["nama"];
    $nidn  = $data["nidn"];
    $email = $data["email"];
    $prodi = $data["prodi"];
    $foto  = $data["foto"];

    // query insert data
    $query = "INSERT INTO dosen (nama, nidn, email, prodi, foto) 
              VALUES ('$nama', '$nidn', '$email', '$prodi', '$foto')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn); // gagal = -1, berhasil = 1
}

function hapus($id) {
    global $conn;

    // Escape ID untuk menghindari SQL injection
    $id = mysqli_real_escape_string($conn, $id);

    // Query untuk menghapus data berdasarkan ID
    $query = "DELETE FROM dosen WHERE id = '$id'";
    mysqli_query($conn, $query);

    // Mengembalikan jumlah baris yang terpengaruh
    return mysqli_affected_rows($conn);
}

function ubah($data) {
    global $conn;

    // Ambil data dari parameter
    $id    = $data["id"];
    $nama  = $data["nama"];
    $nidn  = $data["nidn"];
    $email = $data["email"];
    $prodi = $data["prodi"];
    $foto  = $data["foto"];

    // Escape string untuk menghindari SQL Injection
    $id    = mysqli_real_escape_string($conn, $id);
    $nama  = mysqli_real_escape_string($conn, $nama);
    $nidn  = mysqli_real_escape_string($conn, $nidn);
    $email = mysqli_real_escape_string($conn, $email);
    $prodi = mysqli_real_escape_string($conn, $prodi);
    $foto  = mysqli_real_escape_string($conn, $foto);

    // Query update data dosen berdasarkan id
    $query = "UPDATE dosen SET 
                nama = '$nama',
                nidn = '$nidn',
                email = '$email',
                prodi = '$prodi',
                foto = '$foto'
              WHERE id = '$id'";

    mysqli_query($conn, $query);

    // Mengembalikan jumlah baris yang terpengaruh
    return mysqli_affected_rows($conn);
}

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

?>