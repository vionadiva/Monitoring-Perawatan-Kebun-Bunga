<?php
include 'koneksi.php';

if(isset($_POST['simpan_log'])){
    $id_tanaman = $_POST['id_tanaman'];
    $minggu_ke  = $_POST['minggu_ke'];
    $tanggal    = $_POST['tanggal'];
    $kondisi    = $_POST['kondisi'];
 
    $tindakan   = mysqli_real_escape_string($koneksi, $_POST['tindakan']);
    $catatan    = mysqli_real_escape_string($koneksi, $_POST['catatan']);

    $query_log = "INSERT INTO perkembangan (id_tanaman, minggu_ke, tanggal, kondisi, tindakan, catatan) 
                  VALUES ('$id_tanaman', '$minggu_ke', '$tanggal', '$kondisi', '$tindakan', '$catatan')";
    
    if(mysqli_query($koneksi, $query_log)){

        mysqli_query($koneksi, "UPDATE tanaman SET kondisi = '$kondisi' WHERE id_tanaman = '$id_tanaman'");

        header("location:index.php?page=perkembangan&status=sukses");
    } else {
        echo "Gagal mencatat log: " . mysqli_error($koneksi);
    }
}
?>