<?php
include "config.php";

// Test koneksi API
$result = testApiConnection();

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test API Connection</title>
    <link rel='stylesheet' type='text/css' href='style.css'>
</head>
<body>
    <h2>Test API Connection</h2>
    
    <div class='result-box'>
        <p><strong>Status:</strong> " . ($result['success'] ? 'Success' : 'Failed') . "</p>
        <p><strong>HTTP Code:</strong> " . $result['http_code'] . "</p>
        <p><strong>Response:</strong></p>
        <pre>" . htmlspecialchars($result['response']) . "</pre>";
        
        if (!empty($result['error'])) {
            echo "<p><strong>Error:</strong> " . htmlspecialchars($result['error']) . "</p>";
        }
        
    echo "</div>
    
    <h3>cURL Information</h3>";
    
    if (function_exists('curl_version')) {
        $curl_version = curl_version();
        echo "<p>cURL is enabled</p>";
        echo "<p>Version: " . $curl_version['version'] . "</p>";
    } else {
        echo "<p>cURL is NOT enabled on this server</p>";
    }
    
    echo "
    <h3>API Configuration</h3>
    <p><strong>API URL:</strong> https://api.fonnte.com/send</p>
    <p><strong>API Key:</strong> " . (defined('YOUR_API_KEY') ? 'Set (hidden)' : 'Not set') . "</p>
    
    <h3>Troubleshooting</h3>
    <ul>
        <li>Pastikan API key sudah benar</li>
        <li>Pastikan server dapat terhubung ke internet</li>
        <li>Pastikan nomor telepon dalam format yang benar (08123456789)</li>
        <li>Periksa dokumentasi Fonnte untuk memastikan format request yang benar</li>
    </ul>
    
    <div class='action-buttons'>
        <a href='send_test_message.php' class='button'>Send Test Message</a>
        <a href='index.php' class='button'>Back to Home</a>
    </div>
</body>
</html>";
?>