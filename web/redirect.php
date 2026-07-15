
<?php
$url = $_GET['url'] ?? '';

if (!$url) {
    echo "URL tidak ditemukan.";
    exit;
}

$hash = hash('sha256', $url);
header("Location: /view.php?hash=$hash");
exit;
?>
