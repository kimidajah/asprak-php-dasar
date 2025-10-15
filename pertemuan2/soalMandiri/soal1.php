<?php
$username = "sandi";
$password = "1230K";

if($username == "Sandi" && $password == "1230K"){
    echo "Berhasil login";
}else{
    if($username == "Sandi"){
        echo "Gagal login. Password tidak valid";
    }else{
        if($password == "1230K"){
            echo "Gagal login. Username tidak valid";
        }else{
            echo "Gagal login. Password dan username tidak valid";
        }
    }
}
?>