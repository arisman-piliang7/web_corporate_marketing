<?php
$pages = [
    'http://primatabesibioenergy.space/web/index.html',
    'http://primatabesibioenergy.space/web/bali.html',
    'http://primatabesibioenergy.space/web/binjai.html',
    'http://primatabesibioenergy.space/web/betuah.html',
    'http://primatabesibioenergy.space/web/borneo.html',
    'http://primatabesibioenergy.space/web/upcoming.html',
];

$hashMap = [];
foreach ($pages as $url) {
    $hashMap[hash('sha256', $url)] = $url;
}
?>