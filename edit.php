<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tanaman WHERE id_tanaman = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<div class="card card-full animate-up">
    <h2 style="margin-bottom: 20px; color: var(--pink-barbie);">✿ Edit Data Bunga</h2>
    
    <form action="update.php" method="POST">
        <input type="hidden" name="id_tanaman" value="<?php echo $data['id_tanaman']; ?>">

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Nama Bunga:</label>
            <input type="text" name="nama_bunga" value="<?php echo $data['nama_bunga']; ?>" required>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Jenis Bunga:</label>
            <select name="id_jenis" required>
                <?php 

                $jenis = mysqli_query($koneksi, "SELECT * FROM jenis_bunga");
                while($j = mysqli_fetch_assoc($jenis)){

                    $selected = ($j['id_jenis'] == $data['id_jenis']) ? "selected" : "";
                    echo "<option value='{$j['id_jenis']}' $selected>{$j['nama_jenis']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Tanggal Tanam:</label>
            <input type="date" name="tanggal_tanam" value="<?php echo $data['tanggal_tanam']; ?>" required>
        </div>

        <div class="input-group">
            <label style="font-weight: bold; color: var(--pink-barbie); margin-bottom: 5px; display: block;">Kondisi Terkini:</label>
            <select name="kondisi">
                <option value="Sehat" <?php if($data['kondisi'] == 'Sehat') echo 'selected'; ?>>Sehat</option>
                <option value="Kuncup" <?php if($data['kondisi'] == 'Kuncup') echo 'selected'; ?>>Kuncup</option>
                <option value="Layu" <?php if($data['kondisi'] == 'Layu') echo 'selected'; ?>>Layu</option>
                <option value="Berbunga" <?php if($data['kondisi'] == 'Berbunga') echo 'selected'; ?>>Berbunga</option>
            </select>
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" name="update" class="btn-main">Update Kebun ✿</button>
            <a href="index.php?page=tanaman" style="margin-left: 20px; color: var(--pink-barbie); font-weight: bold; text-decoration: none;">Batal</a>
        </div>
    </form>
</div>