<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM laporan WHERE id_laporan='$id'");
$d = mysqli_fetch_array($data);
?>
<link rel="stylesheet" href="style.css">

<br>
<h1><center>LaporIn</center></h1>
</br>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $d['id_laporan']; ?>">

    Nama Siswa:<br>
    <input type="text" name="nama_siswa" value="<?= $d['nama_siswa']; ?>"><br>

    Kelas:<br>
    <input type="text" name="kelas" value="<?= $d['kelas']; ?>"><br>

    Nama Guru:<br>
    <input type="text" name="nama_guru" value="<?= $d['nama_guru']; ?>"><br>

    Jenis Laporan:<br>
    <input type="text" name="jenis_laporan" value="<?= $d['jenis_laporan']; ?>"><br>

    Deskripsi:<br>
    <textarea name="deskripsi"><?= $d['deskripsi']; ?></textarea><br>

    Tanggal:<br>
    <input type="date" name="tanggal" value="<?= $d['tanggal']; ?>"><br>

    Status:<br>
    <select name="status">
        <option <?= $d['status']=='Menunggu'?'selected':''; ?>>Menunggu</option>
        <option <?= $d['status']=='Diproses'?'selected':''; ?>>Diproses</option>
        <option <?= $d['status']=='Selesai'?'selected':''; ?>>Selesai</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>
