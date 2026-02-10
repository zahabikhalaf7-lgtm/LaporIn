<br>
<h1><center>LaporIn</center></h1>
</br>
<link rel="stylesheet" href="style.css">

<div class="form-card">
<center>
<form action="simpan.php" method="post">
    <input type="text" name="nama_siswa" placeholder="Masukkan nama siswa" required><br>
    
    <input type="text" name="kelas" placeholder="Masukkan kelas" required><br>

    <input type="text" name="nama_guru" placeholder="Masukkan nama guru" required><br>

    <input type="text" name="jenis_laporan" placeholder="Masukkan jenis laporan" required><br>

    <input type="text" name="deskripsi" placeholder="Masukkan deskripsi laporan" required><br>

    Tanggal:<br>
    <input type="date" name="tanggal"><br>

    Status:<br>
    <select name="status">
        <option>Menunggu</option>
        <option>Diproses</option>
        <option>Selesai</option>
    </select><br><br>

    <button type="submit">Simpan</button>
</form>
</center>