<div class="card card-full animate-up">
    <h2 style="margin-bottom: 20px;">📈 Log Perkembangan Mingguan</h2>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Minggu</th>
                    <th>Nama Bunga</th>
                    <th>Tanggal Cek</th>
                    <th>Kondisi</th>
                    <th>Tindakan</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.*, t.nama_bunga 
                        FROM perkembangan p 
                        JOIN tanaman t ON p.id_tanaman = t.id_tanaman 
                        ORDER BY p.tanggal DESC";
                
                $query = mysqli_query($koneksi, $sql);

                if($query && mysqli_num_rows($query) > 0) {
                    while($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>
                                <td><b>Ke-{$row['minggu_ke']}</b></td>
                                <td>{$row['nama_bunga']}</td>
                                <td>{$row['tanggal']}</td>
                                <td><span class='status-badge'>{$row['kondisi']}</span></td>
                                <td style='color: var(--mint); font-weight: bold;'>{$row['tindakan']}</td>
                                <td style='font-size: 13px;'>{$row['catatan']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #888;'>Belum ada log perkembangan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>