<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "eatzy_db (1)"
);

if(!$conn){
    die("Koneksi database gagal"); //Tanda seru (!) berarti "Tidak". Jadi kode di atas membaca: 
                                    //"Jika variabel $conn tidak berhasil terbentuk (gagal tersambung ke database), 
                                    //maka hentikan program (die) dan munculkan tulisan 'Koneksi database gagal'."
}

?>