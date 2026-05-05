<?php
include 'koneksi.php';

if(isset($_POST['update'])){
    $id      = $_POST['id_tanaman'];
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_bunga']);
    $jenis   = $_POST['id_jenis'];
    $tgl     = $_POST['tanggal_tanam'];
    $kondisi = $_POST['kondisi'];

    $query = "UPDATE tanaman SET 
              nama_bunga = '$nama', 
              id_jenis = '$jenis', 
              tanggal_tanam = '$tgl', 
              kondisi = '$kondisi' 
              WHERE id_tanaman = '$id'";
    
    if(mysqli_query($koneksi, $query)){

        header("location:index.php?page=tanaman&status=sukses");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>