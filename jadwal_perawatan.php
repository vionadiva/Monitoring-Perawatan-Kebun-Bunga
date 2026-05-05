<div class="card card-full animate-up">
    <h2 style="margin-bottom: 10px;">📅 Kalender Perawatan</h2>
    <p style="color: #888; margin-bottom: 20px;">Daftar tanaman yang butuh disiram atau dipupuk hari ini.</p>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tanaman</th>
                    <th>Terakhir Cek</th>
                    <th>Interval</th>
                    <th>Status Jadwal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT j.*, t.nama_bunga 
                        FROM jadwal_perawatan j 
                        JOIN tanaman t ON j.id_tanaman = t.id_tanaman";
                $query = mysqli_query($koneksi, $sql);

                if($query && mysqli_num_rows($query) > 0) {
                    while($row = mysqli_fetch_assoc($query)) {
                        $tgl_next = date('Y-m-d', strtotime($row['terakhir_cek'] . " + {$row['interval_hari']} days"));
                        $hari_ini = date('Y-m-d');
                        
                        $is_due = ($hari_ini >= $tgl_next);
                        $status_text = $is_due ? "🚨 Waktunya Cek!" : "✅ Terjadwal";
                        $btn_class = $is_due ? "btn-main" : "btn-main"; // Bisa dibedakan di CSS nanti jika perlu

                        echo "<tr>
                                <td><b>{$row['nama_bunga']}</b></td>
                                <td>{$row['terakhir_cek']}</td>
                                <td>Tiap {$row['interval_hari']} Hari</td>
                                <td><span class='status-badge'>$status_text</span></td>
                                <td>
                                    <a href='selesai_perawatan.php?id={$row['id_jadwal']}' class='btn-main' style='padding: 8px 15px; font-size: 11px; text-decoration: none;'>Selesaikan</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #888;'>Belum ada jadwal.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>