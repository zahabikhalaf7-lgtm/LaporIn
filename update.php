<?php
include 'koneksi.php';

mysqli_query($conn, "UPDATE laporan SET
    nama_siswa='$_POST[nama_siswa]',
    kelas='$_POST[kelas]',
    nama_guru='$_POST[nama_guru]',
    jenis_laporan='$_POST[jenis_laporan]',
    deskripsi='$_POST[deskripsi]',
    tanggal='$_POST[tanggal]',
    status='$_POST[status]'
WHERE id_laporan='$_POST[id]'");

header("location:index.php");
?>
