
<?php
require_once 'data.php';

$hash = $_GET['hash'] ?? '';

if (!$hash) {
    echo "Hash tidak ditemukan.";
    exit;
}

if (isset($hashMap[$hash])) {
    $realUrl = $hashMap[$hash];

    $path = parse_url($realUrl, PHP_URL_PATH);
    $localPath = __DIR__ . $path;

    if (file_exists($localPath)) {
        readfile($localPath);
    } else {
        echo "File tidak ditemukan: $localPath";
    }
} else {
    echo "Hash tidak cocok dengan halaman manapun.";
}
?>
