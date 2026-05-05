<div class="card card-full animate-up">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">✿ Daftar Koleksi Bunga</h2>
        <a href="index.php?page=tambah" class="btn-main" style="text-decoration: none; padding: 10px 20px; font-size: 14px;">+ Tambah Bunga</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Bunga</th>
                    <th>Tanggal Tanam</th>
                    <th>Kondisi Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM tanaman ORDER BY id_tanaman DESC";
                $query = mysqli_query($koneksi, $sql);

                if(mysqli_num_rows($query) > 0) {
                    while($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>
                                <td><b>{$row['nama_bunga']}</b></td>
                                <td>{$row['tanggal_tanam']}</td>
                                <td><span class='status-badge'>{$row['kondisi']}</span></td>
                                <td>
                                    <a href='index.php?page=edit&id={$row['id_tanaman']}' style='color: var(--mint); text-decoration: none; font-weight: 800;'>Edit</a>
                                    <span style='color: #eee; margin: 0 5px;'>|</span>
                                    <a href='hapus.php?id={$row['id_tanaman']}' style='color: var(--pink-barbie); text-decoration: none; font-weight: bold;' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding: 30px; color: #888;'>Belum ada koleksi bunga.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>