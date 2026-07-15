<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "OPcache berhasil di-flush!";
} else {
    echo "OPcache tidak aktif atau tidak tersedia.";
}
?>
