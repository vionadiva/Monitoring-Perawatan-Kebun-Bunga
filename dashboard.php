<div class="card card-large" style="display: flex; justify-content: space-between; align-items: center; padding-right: 10px;">
    <div style="flex: 1;">
        <h2 style="color: #ff4d6d; font-size: 32px; margin-bottom: 5px;">Hi Florist! 🌸✨</h2>
        <p style="font-size: 16px; margin-bottom: 20px; line-height: 1.5;">Kebun kamu hari ini terlihat cerah. Jangan lupa beri pupuk organik ya!</p>
        <button class="btn-main" onclick="location.href='index.php?page=tambah'">
            <img src="https://cdn-icons-png.flaticon.com/512/3258/3258525.png" style="width: 20px; vertical-align: middle; margin-right: 8px; filter: brightness(0) invert(1);"> 
            Tambah Bunga Baru
        </button>
    </div>
    <img src="butterfly.png" alt="Ilustrasi Taman" style="width: 180px; drop-shadow: 2px 4px 6px rgba(0,0,0,0.1);">
</div>

<div class="card">
    <h3 style="color: #ff7494; font-size: 17px; border-bottom: 2px dashed #ffb5c6; padding-bottom: 10px; margin-bottom: 15px;">🌤️ Ringkasan Kebun</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <img src="https://cdn-icons-png.flaticon.com/512/3222/3222800.png" style="width: 35px;" alt="Sun">
            <div>
                <div style="font-size: 11px; color: #887a7c;">Cuaca</div>
                <div style="font-weight: 800; color: #5a4a4d; font-size: 14px;">Cerah, 28°C</div>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <img src="https://cdn-icons-png.flaticon.com/512/728/728093.png" style="width: 35px;" alt="Water">
            <div>
                <div style="font-size: 11px; color: #887a7c;">Kelembapan</div>
                <div style="font-weight: 800; color: #5a4a4d; font-size: 14px;">65%</div>
            </div>
        </div>
    </div>
</div>

<div class="card" style="display: flex; align-items: center; gap: 15px; background: linear-gradient(135deg, rgba(255,240,243,0.9), rgba(255,194,209,0.5)); border: 2px solid white;">
    <img src="orchid.png" alt="Anggrek" style="width: 70px; filter: drop-shadow(0px 5px 5px rgba(255,116,148,0.3));">
    <div>
        <h3 style="margin-bottom: 2px; font-size: 15px; color: #d6336c;">Bunga Unggulan Hari Ini</h3>
        <b style="color: #5a4a4d; font-size: 14px;">Bunga Anggrek</b>
        <p style="font-size: 11px; margin-top: 5px; color: #777; line-height: 1.4;">Cantik sekali! Jangan lupa beri pupuk cair sore ini.</p>
    </div>
</div>

<div class="card" style="text-align: center; background: linear-gradient(135deg, #e2f0d9, #c1d37f); border: 2px solid white;">
    <h3 style="color: #4b5d30; margin-bottom: 5px;">Total Pot Cantik</h3>
    <h1 style="font-size: 60px; color: #3a4a20; margin: 0; text-shadow: 2px 2px 0px white;">
        <?php 
        $res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tanaman");
        echo mysqli_fetch_assoc($res)['total'];
        ?>
    </h1>
    <p style="font-size: 13px; color: #4b5d30; font-weight: 800; margin-top: 5px;">Terdaftar di Sistem</p>
</div>

<div class="card" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
    <img src="https://cdn-icons-png.flaticon.com/512/4060/4060133.png" style="width: 50px; margin-bottom: 10px;">
    <b style="color: #5a4a4d;">Cek Log Mingguan!</b>
    <p style="font-size: 12px; color: #887a7c; margin-top: 5px;">Pastikan semua tanaman sudah diperiksa minggu ini.</p>
</div>

<div class="card card-full">
    <h3 style="margin-bottom: 15px;">🌿 Koleksi Tanaman Terbaru</h3>
    <table style="width: 100%; text-align: left;">
        <thead>
            <tr><th>Bunga</th><th>Tanggal Tanam</th><th>Kondisi</th></tr>
        </thead>
        <tbody>
            <?php 
            $q = mysqli_query($koneksi, "SELECT * FROM tanaman ORDER BY id_tanaman DESC LIMIT 3");
            if(mysqli_num_rows($q) > 0){
                while($r = mysqli_fetch_assoc($q)) {
                    echo "<tr>
                            <td><b>{$r['nama_bunga']}</b></td>
                            <td>" . date('d M Y', strtotime($r['tanggal_tanam'])) . "</td>
                            <td><span class='status-badge'>{$r['kondisi']}</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center; color: #888; font-style: italic;'>Belum ada tanaman yang ditambahkan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>