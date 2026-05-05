<div class="card card-full animate-up">
    <h2 style="margin-bottom: 20px; color: var(--pink-barbie);">📝 Tambah Log Perkembangan</h2>
    
    <form action="simpan_perkembangan.php" method="POST">
        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Pilih Bunga:</label>
            <select name="id_tanaman" required>
                <option value="">-- Pilih Bunga yang Ingin Dicatat --</option>
                <?php 

                $tanaman = mysqli_query($koneksi, "SELECT * FROM tanaman");
                while($t = mysqli_fetch_assoc($tanaman)){
                    echo "<option value='{$t['id_tanaman']}'>{$t['nama_bunga']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Minggu Ke-:</label>
            <input type="number" name="minggu_ke" placeholder="Contoh: 1" min="1" required>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Tanggal Pengecekan:</label>
            <input type="date" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Kondisi Terkini:</label>
            <select name="kondisi">
                <option value="Sehat">Sehat</option>
                <option value="Kuncup">Kuncup</option>
                <option value="Berbunga">Berbunga</option>
                <option value="Layu">Layu</option>
                <option value="Kering">Kering</option>
            </select>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Tindakan yang Dilakukan:</label>
            <input type="text" name="tindakan" placeholder="Contoh: Menyiram dan memotong daun kering" required>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Catatan Tambahan:</label>
            <textarea name="catatan" rows="3" placeholder="Ceritakan perkembangan bunganya di sini..."></textarea>
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" name="simpan_log" class="btn-main">Simpan Catatan ✨</button>
            <a href="index.php?page=perkembangan" style="margin-left: 20px; color: var(--pink-barbie); font-weight: bold; text-decoration: none;">Batal</a>
        </div>
    </form>
</div>