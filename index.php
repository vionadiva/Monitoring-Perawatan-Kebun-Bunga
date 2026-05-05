<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Garden Flora | ✿ Viona ✿</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<center>
    <h1 style="color: #ff4d6d; background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(8px); display: inline-block; padding: 10px 40px; border-radius: 50px; border: 3px solid white; box-shadow: 0 8px 20px rgba(255, 116, 148, 0.3); font-size: 45px; margin-top: 20px; margin-bottom: 10px; text-shadow: none;">✿ Garden Flora ✿</h1>
    <br>
    <p style="background: white; display: inline-block; padding: 5px 25px; border-radius: 50px; font-weight: 800; color: #888; margin-top: 0;">Monitoring Kebun Viona Diva Shifana</p>
</center>

<nav>
    <a href="index.php">Dashboard</a>
    <a href="index.php?page=tanaman">Koleksi Bunga</a>
    <a href="index.php?page=tambah">Tambah Bunga</a>
    <a href="index.php?page=perkembangan">Log Mingguan</a>
    <a href="index.php?page=jadwal">Jadwal Cek</a>
</nav>

<div class="bento-grid">
    <?php 
    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
    switch ($page) {
        case 'dashboard': include "dashboard.php"; break;
        case 'tanaman': include "tampil_tanaman.php"; break;
        case 'tambah': include "form_tambah.php"; break;
        case 'perkembangan': include "tampil_perkembangan.php"; break;
        case 'jadwal': include "jadwal_perawatan.php"; break;
        case 'edit': include "edit.php"; break;
        default: include "dashboard.php"; break;
    }
    ?>
</div>

<?php if(isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
<script>Swal.fire({title: 'Berhasil!', text: 'Data sudah tersimpan ✨', icon: 'success', confirmButtonColor: '#ff85a1'});</script>
<?php endif; ?>

</body>
</html>