<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "eatzy_db (1)"
);

if(!$conn){
    die("Koneksi database gagal");
}

?>