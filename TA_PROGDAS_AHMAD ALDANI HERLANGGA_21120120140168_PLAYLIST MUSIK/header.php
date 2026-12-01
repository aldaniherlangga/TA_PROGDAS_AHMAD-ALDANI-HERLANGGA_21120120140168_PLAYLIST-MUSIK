<?php
// header.php
// Bagian atas setiap halaman: kolom samping berisi menu dan daftar playlist. Modul GUI.
// Halaman yang memakai file ini harus mengisi $judulHalaman lebih dulu.
// $menuAktif boleh diisi 'beranda' atau 'cari', $playlistAktif boleh diisi nama playlist,
// supaya menu yang sedang dibuka ditandai.

$pesan = ambilPesan();
$playlistSamping = bacaData();
$menuAktif = $menuAktif ?? '';
$playlistAktif = $playlistAktif ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= bersihkan($judulHalaman) ?> - Pemutar Playlist Musik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="aplikasi">

<header class="samping">
    <a class="logo" href="index.php">Pemutar Playlist Musik</a>

    <nav class="menu" aria-label="Menu utama">
        <a href="index.php" <?= $menuAktif == 'beranda' ? 'aria-current="page"' : '' ?>><?= ikon('rumah') ?>Beranda</a>
        <a href="cari.php" <?= $menuAktif == 'cari' ? 'aria-current="page"' : '' ?>><?= ikon('cari') ?>Cari Lagu</a>
    </nav>

    <nav class="pustaka" aria-label="Daftar playlist">
        <p class="label-pustaka">Playlist kamu</p>
        <?php if (count($playlistSamping) == 0): ?>
            <p class="kosong-kecil">Belum ada playlist.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($playlistSamping as $item): ?>
                    <li>
                        <a href="playlist.php?nama=<?= urlencode($item->getNama()) ?>" <?= $item->getNama() == $playlistAktif ? 'aria-current="page"' : '' ?>>
                            <span class="nama"><?= bersihkan($item->getNama()) ?></span>
                            <span class="jumlah"><?= $item->jumlahLagu() ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </nav>
</header>

<div class="kanan">
<main class="isi-utama">
<?php if ($pesan !== null): ?>
    <div class="pesan pesan-<?= bersihkan($pesan['jenis']) ?>" role="status"><?= bersihkan($pesan['teks']) ?></div>
<?php endif; ?>
