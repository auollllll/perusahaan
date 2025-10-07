<?php
// tambah.php
include "config.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
    $gaji = $_POST['gaji'];
    $nomor_telepon = $_POST['nomor_telepon'];
    
    mysqli_query($conn, "INSERT INTO karyawan (nama, jabatan, alamat, gaji, nomor_telepon) VALUES ('$nama', '$jabatan','$alamat', '$gaji', '$nomor_telepon')");
    
    // Kirim pesan setelah menambah karyawan
    $api_result = sendMessage($nomor_telepon, $nama, $jabatan, $alamat, $gaji, 'tambah');
    
    // Simpan hasil API di session
    $_SESSION['api_result'] = $api_result;
    
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>Tambah Karyawan</h2>
    <form method="post">
        Nama: <input type="text" name="nama" required><br>
        Jabatan: <input type="text" name="jabatan" required><br>
        Alamat: <input type="text" name="alamat" required><br>
        Gaji: <input type="text" name="gaji" required><br>
        Nomor Telepon: <input type="text" name="nomor_telepon" placeholder="" required><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>