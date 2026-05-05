<?php
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "DELETE FROM tanaman WHERE id_tanaman = '$id'";

    if(mysqli_query($koneksi, $query)){

        header("location:index.php?page=tanaman&status=sukses");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}
?>