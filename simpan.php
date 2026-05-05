<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_bunga']);
    $id_jenis = $_POST['id_jenis'];
    $tgl      = $_POST['tanggal_tanam'];
    $kondisi  = $_POST['kondisi'];
    $interval = $_POST['interval_hari'];

    $query_tanaman = "INSERT INTO tanaman (nama_bunga, id_jenis, tanggal_tanam, kondisi) 
                      VALUES ('$nama', '$id_jenis', '$tgl', '$kondisi')";
    
    if(mysqli_query($koneksi, $query_tanaman)){

        $id_baru = mysqli_insert_id($koneksi);

        $query_jadwal = "INSERT INTO jadwal_perawatan (id_tanaman, interval_hari, terakhir_cek) 
                         VALUES ('$id_baru', '$interval', '$tgl')";
        mysqli_query($koneksi, $query_jadwal);

        header("location:index.php?page=tanaman&status=sukses");
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }
}
?>