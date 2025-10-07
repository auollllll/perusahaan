<?php
// hapus.php
include "config.php";
session_start();

$id = $_GET['id_karyawan'];

// Ambil data karyawan sebelum menghapus
$res = mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan=$id");
$row = $res->fetch_assoc();
$nomor_telepon = $row['nomor_telepon'];
$nama = $row['nama'];
$jabatan = $row['jabatan'];
$alamat = $row['alamat'];
$gaji = $row['gaji'];

mysqli_query($conn, "DELETE FROM karyawan WHERE id_karyawan=$id");

// Kirim pesan setelah menghapus karyawan
$api_result = sendMessage($nomor_telepon, $nama, $jabatan, $alamat, $gaji, 'hapus');

// Simpan hasil API di session
$_SESSION['api_result'] = $api_result;

header("Location: index.php");
exit();
?>