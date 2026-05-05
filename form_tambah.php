<div class="card card-full animate-up">
    <h2 style="margin-bottom: 20px;">✿ Tambah Koleksi Bunga Baru</h2>
    
    <form action="simpan.php" method="POST">
        <div class="input-group">
            <label>Nama Bunga:</label>
            <input type="text" name="nama_bunga" placeholder="Contoh: Mawar Merah" required>
        </div>

        <div class="input-group">
            <label>Jenis Bunga:</label>
            <select name="id_jenis" required>
                <option value="">-- Pilih Jenis --</option>
                <?php 
                // $koneksi sudah dipanggil di index.php
                $jenis = mysqli_query($koneksi, "SELECT * FROM jenis_bunga");
                while($j = mysqli_fetch_assoc($jenis)){
                    echo "<option value='{$j['id_jenis']}'>{$j['nama_jenis']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="input-group">
            <label>Tanggal Tanam:</label>
            <input type="date" name="tanggal_tanam" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="input-group">
            <label>Kondisi Awal:</label>
            <select name="kondisi">
                <option value="Sehat">Sehat</option>
                <option value="Kuncup">Kuncup</option>
                <option value="Layu">Layu</option>
                <option value="Berbunga">Berbunga</option>
            </select>
        </div>

        <div class="input-group">
            <label>Interval Cek (Hari):</label>
            <input type="number" name="interval_hari" value="1" min="1" required>
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" name="submit" class="btn-main">Simpan ke Kebun ✿</button>
            <a href="index.php?page=tanaman" style="margin-left: 20px; color: var(--pink-barbie); font-weight: bold; text-decoration: none;">Batal</a>
        </div>
    </form>
</div>