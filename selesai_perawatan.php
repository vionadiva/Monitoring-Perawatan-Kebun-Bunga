<?php
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $hari_ini = date('Y-m-d'); 

    $query = "UPDATE jadwal_perawatan SET terakhir_cek = '$hari_ini' WHERE id_jadwal = '$id'";

    if(mysqli_query($koneksi, $query)){
 
        header("location:index.php?page=jadwal&status=sukses");
    } else {
        echo "Gagal memperbarui jadwal: " . mysqli_error($koneksi);
    }
}
?>