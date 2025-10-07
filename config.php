<?php
// config.php - koneksi DB + fungsi kirim pesan via API (perbaikan)

// Koneksi database
$conn = mysqli_connect("localhost", "root", "", "perusahaan");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Konstanta perusahaan
define('NAMA_PERUSAHAAN', 'PT. Pertamina');       
define('NAMA_DIREKTUR', 'Aulia Maratus Solekhah');

// ---- KONFIG API: ubah sesuai provider ----
$API_URL = "https://api.fonnte.com/send";   
$API_KEY = "JDrdZtexcs6tSxdXdZin"; 
// -------------------------------------------

/**
 * Bersihkan/normalisasi nomor telepon ke format internasional (contoh Indonesia -> 62...)
 */
function normalize_phone($phone) {
    // Hapus semua karakter non-digit
    $p = preg_replace('/[^0-9]/', '', $phone);
    
    // Jika nomor dimulai dengan 62, pastikan tidak ada awalan 0
    if (substr($p, 0, 2) === '62') {
        // Hapus 0 di depan jika ada (contoh: 62089505439282 -> 6289505439282)
        if (substr($p, 2, 1) === '0') {
            $p = '62' . substr($p, 3);
        }
        return $p;
    }
    
    // Jika nomor dimulai dengan 0, ganti dengan 62
    if (substr($p, 0, 1) === '0') {
        return '62' . substr($p, 1);
    }
    
    // Jika nomor tidak dimulai dengan 62 atau 0, tambahkan 62
    return '62' . $p;
}

/**
 * Kirim pesan via API. Kembalikan array berisi success/http_code/response/error
 */
function sendMessage($nomor_telepon, $nama, $jabatan, $alamat, $gaji, $tipe = 'tambah') {
    global $API_URL, $API_KEY;

    // Normalisasi nomor
    $to = normalize_phone($nomor_telepon);
    
    // Pastikan nomor tidak lebih dari 15 digit (format internasional max 15 digit)
    $to = substr($to, 0, 15);

    // Susun pesan sesuai tipe operasi
    if ($tipe == 'hapus') {
        $message = "Kepada Yth. $nama\n";
        $message .= "Data Anda telah dihapus dari sistem " . NAMA_PERUSAHAAN . ".\n";
        $message .= "Terima kasih atas kerjasama Anda.\n\n";
        $message .= "Hormat kami,\n";
        $message .= NAMA_DIREKTUR;
    } else {
        $message = "Selamat anda telah diterima di perusahaan kami dengan identitas:\n";
        $message .= "Nama: $nama\n";
        $message .= "Jabatan: $jabatan\n";
        $message .= "Alamat: $alamat\n";
        $message .= "Gaji: $gaji\n\n";
        $message .= "Di " . NAMA_PERUSAHAAN . " dan oleh direktur " . NAMA_DIREKTUR;
    }

    // Payload JSON (sesuai format Fonnte)
    $payload = json_encode([
        'target' => $to,
        'message' => $message,
        'countryCode' => '62'  // Hapus jika tidak diperlukan
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $API_URL);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    // Headers untuk Fonnte
    $headers = [
        'Content-Type: application/json',
        'Authorization: ' . $API_KEY
    ];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    // Timeout
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    curl_close($ch);

    // Beberapa provider memberi 201 ketika berhasil
    $success = in_array($http_code, [200, 201]);

    // Jika response JSON, decode untuk memudahkan debugging
    $decoded = null;
    if ($response) {
        $decoded = json_decode($response, true);
    }

    return [
        'success' => $success,
        'http_code' => $http_code,
        'response' => $response,
        'response_json' => $decoded,
        'error' => $error,
        'message' => $message,
        'phone' => $to
    ];
}
?>