<?php
$conn = mysqli_connect("localhost", "root", "", "latihandb1");

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambah($data) {
    global $conn;

    $nama  = htmlspecialchars($data["nama"]);
    $nidn  = htmlspecialchars($data["nidn"]);
    $email = htmlspecialchars($data["email"]);
    $prodi = htmlspecialchars($data["prodi"]);

    // Upload foto
    $foto = upload();
    if (!$foto) {
        return -1; // jika upload gagal
    }

    $query = "INSERT INTO dosen (nama, nidn, email, prodi, foto) 
              VALUES ('$nama', '$nidn', '$email', '$prodi', '$foto')";
    
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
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


function upload() {
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    if ($error === 4) {
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    if ($ukuranFile > 1000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    $newFileName = uniqid() . '.' . $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $newFileName);

    return 'img/' . $newFileName;
}

function registrasi($data) {
    global $conn;

    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $password2 = mysqli_real_escape_string($conn, $data["password2"]);
 
    // Cek username apakah sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM registrasi WHERE username = '$username'");

    if (mysqli_fetch_assoc($result)) {
        echo "<script>
                alert('Username sudah terdaftar!');
            </script>";
        return false;
    }
    // cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>
                alert('Konfirmasi password tidak sesuai');
            </script>";
        return false;
    }
    // //enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
    //$password = md5($password);

    //tambahkan user baru ke db
    mysqli_query($conn, "INSERT INTO registrasi VALUES ('','$username','$password')");

    return mysqli_affected_rows($conn);

 
}
?>