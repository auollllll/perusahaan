<?php
// index.php
include "config.php";
session_start();

$result = mysqli_query($conn, "SELECT * FROM karyawan");

// Cek ada hasil API dari session
$api_result = isset($_SESSION['api_result']) ? $_SESSION['api_result'] : null;
unset($_SESSION['api_result']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .api-result {
            margin: 20px 0;
            padding: 15px;
            border-radius: 5px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h2>Data Karyawan</h2>
    
    <!-- <?php if ($api_result): ?>
    <div class="api-result <?php echo $api_result['success'] ? 'success' : 'error'; ?>">
        <h3>Status Pengiriman Pesan:</h3>
        <p><strong>Status:</strong> <?php echo $api_result['success'] ? 'Berhasil' : 'Gagal'; ?></p>
        <p><strong>Kode HTTP:</strong> <?php echo $api_result['http_code']; ?></p>
        <p><strong>Nomor Tujuan:</strong> <?php echo htmlspecialchars($api_result['phone']); ?></p>
        <p><strong>Pesan:</strong></p>
        <pre><?php echo htmlspecialchars($api_result['message']); ?></pre>
        <p><strong>Respon API:</strong></p>
        <pre><?php echo htmlspecialchars($api_result['response']); ?></pre>
        <?php if (!empty($api_result['error'])): ?>
        <p><strong>Error:</strong> <?php echo htmlspecialchars($api_result['error']); ?></p>
        <?php endif; ?>
    </div>
    <?php endif; ?> -->
    
    <div class="action-buttons">
        <a href="tambah.php">Tambah Data</a>
    </div>
    
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Alamat</th>
            <th>Gaji</th>
            <th>Nomor Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id_karyawan']; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['jabatan']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td><?= htmlspecialchars($row['gaji']); ?></td>
                <td><?= htmlspecialchars($row['nomor_telepon']); ?></td>
                <td>
                    <a href="edit.php?id_karyawan=<?= $row['id_karyawan']; ?>">Edit</a> |
                    <a href="hapus.php?id_karyawan=<?= $row['id_karyawan']; ?>" onclick="return confirm('Hapus data karyawan ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>