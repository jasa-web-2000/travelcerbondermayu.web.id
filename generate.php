<?php

/*
 * Generator halaman rute menjadi HTML statis.
 *
 * Cara pakai (dari terminal, di folder project yang berisi rute.php):
 *     php generate.php
 *
 * Hasil:
 *   - index.html di root (dari index.php)
 *   - rute/<slug>/index.html untuk setiap rute di $rute
 */

if (PHP_SAPI !== 'cli') {
    exit('Jalankan skrip ini lewat CLI: php generate.php');
}

/* ------------------------------------------------------------
 | Mode render: dipanggil oleh mode build, satu slug per proses.
 | Perlu proses terpisah karena rute.php mendeklarasikan fungsi,
 | dan fungsi tidak boleh dideklarasikan dua kali dalam satu proses.
 ------------------------------------------------------------ */
if (isset($argv[1])) {
    chdir(__DIR__);

    if ($argv[1] === '--home') {
        require __DIR__ . '/index.php';
    } else {
        $_SERVER['REQUEST_URI'] = '/rute/' . $argv[1] . '/';
        require __DIR__ . '/template/rute.php';
    }
    exit;
}

/* ------------------------------------------------------------
 | Mode build: loop semua rute dan simpan hasilnya.
 ------------------------------------------------------------ */
require_once __DIR__ . '/template/helper.php';

$outDir = __DIR__ . '/rute';
$ok     = 0;
$gagal  = 0;

foreach ($rute as $index => $item) {
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($item))), '-');

    $cmd  = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . escapeshellarg($slug);
    $html = shell_exec($cmd);

    if ($html === null || trim($html) === '') {
        $gagal++;
        echo "GAGAL : {$slug}\n";
        continue;
    }

    $dir = $outDir . '/' . $slug;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        $gagal++;
        echo "GAGAL : {$slug} (folder tidak bisa dibuat)\n";
        continue;
    }

    file_put_contents($dir . '/index.html', $html);
    $ok++;
    echo "OK    $index : rute/{$slug}/index.html\n";
}

/* Halaman home: index.php -> index.html di root */
$homeHtml = shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --home');

if ($homeHtml === null || trim($homeHtml) === '') {
    $gagal++;
    echo "GAGAL : index.html\n";
} else {
    file_put_contents(__DIR__ . '/index.html', $homeHtml);
    $ok++;
    echo "OK    : index.html\n";
}

echo "\nSelesai: {$ok} file dibuat, {$gagal} gagal.\n";
