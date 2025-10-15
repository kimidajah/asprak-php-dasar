<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "latihandb");

// Fungsi query
function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi tambah
function tambah($data) {
    global $conn;
    $nim = htmlspecialchars($data["nim"]);
    $nama = htmlspecialchars($data["nama"]);
    $jurusan = htmlspecialchars($data["jurusan"]);

    $query = "INSERT INTO mahasiswa (nim, nama, jurusan)
              VALUES ('$nim', '$nama', '$jurusan')";
    return mysqli_query($conn, $query);
}

// Fungsi ubah
function ubah($data) {
    global $conn;
    $id = $data["id"];
    $nim = htmlspecialchars($data["nim"]);
    $nama = htmlspecialchars($data["nama"]);
    $jurusan = htmlspecialchars($data["jurusan"]);

    $query = "UPDATE mahasiswa SET
                nim = '$nim',
                nama = '$nama',
                jurusan = '$jurusan'
              WHERE id_mahasiswa = $id";
    return mysqli_query($conn, $query);
}

// Fungsi hapus
function hapus($id) {
    global $conn;
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id_mahasiswa = $id");
    return mysqli_affected_rows($conn);
}

// Fungsi ambil KRS berdasarkan id mahasiswa
function getKRSByMahasiswa($id_mahasiswa) {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM krs WHERE id_mahasiswa = $id_mahasiswa");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Fungsi tambah KRS
function tambahKRS($data) {
    global $conn;
    $id_mahasiswa = $data["id_mahasiswa"];
    $kode_mk = htmlspecialchars($data["kode_mk"]);
    $nama_mk = htmlspecialchars($data["nama_mk"]);
    $semester = htmlspecialchars($data["semester"]);

    $query = "INSERT INTO krs (id_mahasiswa, kode_mk, nama_mk, semester)
              VALUES ('$id_mahasiswa', '$kode_mk', '$nama_mk', '$semester')";
    return mysqli_query($conn, $query);
}

// Fungsi hapus KRS
function hapusKRS($id_krs) {
    global $conn;
    mysqli_query($conn, "DELETE FROM krs WHERE id_krs = $id_krs");
    return mysqli_affected_rows($conn);
}

?>
