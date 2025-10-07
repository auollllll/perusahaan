<?php
// edit.php
include "config.php";
session_start();

$id = $_GET['id_karyawan'];
$res = mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan=$id");
$row = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
    $gaji = $_POST['gaji'];
    $nomor_telepon = $_POST['nomor_telepon'];
    
    mysqli_query($conn, "UPDATE karyawan SET nama='$nama', jabatan='$jabatan', alamat='$alamat', gaji='$gaji', nomor_telepon='$nomor_telepon' WHERE id_karyawan=$id");
    
    // Kirim pesan setelah mengedit karyawan
    $api_result = sendMessage($nomor_telepon, $nama, $jabatan, $alamat, $gaji, 'edit');
    
    // Simpan hasil API di session
    $_SESSION['api_result'] = $api_result;
    
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Karyawan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h2>Edit Karyawan</h2>
    <form method="POST">
        Nama: <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required><br><br>
        Jabatan: <input type="text" name="jabatan" value="<?= htmlspecialchars($row['jabatan']); ?>" required><br><br>
        Alamat: <input type="text" name="alamat" value="<?= htmlspecialchars($row['alamat']); ?>" required><br><br>
        Gaji: <input type="text" name="gaji" value="<?= htmlspecialchars($row['gaji']); ?>" required><br><br>
        Nomor Telepon: <input type="text" name="nomor_telepon" value="<?= htmlspecialchars($row['nomor_telepon']); ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>