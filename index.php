<?php
include 'koneksi.php';
?>
<link rel="stylesheet" href="style.css">

<br>
<h1><center>LaporIn</center></h1>
</br>
<a href="tambah.php" class="button-tambah">+ Tambah Laporan</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Nama Guru</th>
        <th>Jenis</th>
        <th>Deskripsi</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM laporan");

while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_siswa']; ?></td>
    <td><?= $d['kelas']; ?></td>
    <td><?= $d['nama_guru']; ?></td>
    <td><?= $d['jenis_laporan']; ?></td>
    <td><?= $d['deskripsi']; ?></td>
    <td><?= $d['tanggal']; ?></td>
    <td><?= $d['status']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_laporan']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id_laporan']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
