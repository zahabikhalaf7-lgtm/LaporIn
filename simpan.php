<?php
include 'koneksi.php';

mysqli_query($conn, "INSERT INTO laporan 
(nama_siswa, kelas, nama_guru, jenis_laporan, deskripsi, tanggal, status)
VALUES(
    '$_POST[nama_siswa]',
    '$_POST[kelas]',
    '$_POST[nama_guru]',
    '$_POST[jenis_laporan]',
    '$_POST[deskripsi]',
    '$_POST[tanggal]',
    '$_POST[status]'
)");

header("location:index.php");
?>
