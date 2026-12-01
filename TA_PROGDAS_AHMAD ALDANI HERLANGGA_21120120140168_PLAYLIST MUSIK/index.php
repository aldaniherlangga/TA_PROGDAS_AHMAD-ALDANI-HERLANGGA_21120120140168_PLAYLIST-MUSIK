<?php
// index.php
// Beranda: semua playlist dalam bentuk kartu dan form membuat playlist baru.

require_once 'fungsi.php';
session_start();

$daftarPlaylist = bacaData();
$judulHalaman = 'Beranda';
$menuAktif = 'beranda';
include 'header.php';
?>

<h1>Playlist kamu</h1>
<p class="info">
    <?php if (count($daftarPlaylist) == 0): ?>
        Mulai dengan membuat playlist, lalu isi dengan lagu dari YouTube.
    <?php else: ?>
        <?= count($daftarPlaylist) ?> playlist tersimpan.
    <?php endif; ?>
</p>

<form class="form-baris" method="post" action="proses.php">
    <input type="hidden" name="aksi" value="buat_playlist">
    <div class="kolom">
        <label for="nama">Nama playlist baru</label>
        <input type="text" id="nama" name="nama" maxlength="50" placeholder="Contoh: Lagu Belajar Malam" required>
    </div>
    <button type="submit" class="tombol tombol-utama"><?= ikon('tambah') ?>Buat playlist</button>
</form>

<?php if (count($daftarPlaylist) == 0): ?>
    <div class="kosong-besar">
        <?= ikon('musik') ?>
        <p>Belum ada playlist. Ketik nama playlist di atas lalu tekan Buat playlist.</p>
    </div>
<?php else: ?>
    <ul class="grid-playlist">
        <?php foreach ($daftarPlaylist as $playlist): ?>
            <li>
                <a class="kartu-playlist" href="playlist.php?nama=<?= urlencode($playlist->getNama()) ?>">
                    <?= sampulPlaylist($playlist) ?>
                    <span class="nama"><?= bersihkan($playlist->getNama()) ?></span>
                    <span class="info"><?= $playlist->jumlahLagu() ?> lagu · <?= formatDurasi($playlist->totalDurasiDetik()) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include 'footer.php'; ?>
