<?php
// playlist.php
// Menampilkan isi playlist dan memungkinkan pengguna
// memutar lagu tertentu sesuai pilihan.

require_once 'fungsi.php';
session_start();

// Mengambil nama playlist dari URL.
$nama = ambilTeks($_GET, 'nama');

// Membaca data playlist.
$daftarPlaylist = bacaData();

// Memeriksa apakah playlist tersedia.
if (!isset($daftarPlaylist[$nama])) {
    setPesan('Playlist tidak ditemukan', 'gagal');
    header('Location: index.php');
    exit;
}

// Mengambil playlist yang dipilih.
$playlist = $daftarPlaylist[$nama];

// Mengatur informasi halaman.
$judulHalaman = $playlist->getNama();
$playlistAktif = $playlist->getNama();

include 'header.php';
?>

<!-- HEADER PLAYLIST -->
<section class="kepala-playlist">

    <?= sampulPlaylist($playlist, true) ?>

    <div>
        <p class="jenis">Playlist</p>

        <h1><?= bersihkan($playlist->getNama()) ?></h1>

        <p class="info">
            <?= $playlist->jumlahLagu() ?> lagu
            · total <?= formatDurasi($playlist->totalDurasiDetik()) ?>
        </p>
    </div>

</section>


<!-- TOMBOL AKSI PLAYLIST -->
<div class="aksi">

    <?php if (!$playlist->kosong()): ?>

        <!-- Memutar playlist dari lagu pertama -->
        <a
            class="tombol tombol-utama tombol-besar"
            href="putar.php?nama=<?= urlencode($playlist->getNama()) ?>">
            <?= ikon('putar') ?> Putar
        </a>

    <?php endif; ?>

    <!-- Menambahkan lagu -->
    <a
        class="tombol tombol-garis"
        href="cari.php?ke=<?= urlencode($playlist->getNama()) ?>">
        <?= ikon('tambah') ?> Tambah lagu
    </a>

    <!-- Menghapus seluruh playlist -->
    <form
        method="post"
        action="proses.php"
        onsubmit="return confirm('Hapus playlist ini beserta semua lagunya?')">

        <input type="hidden" name="aksi" value="hapus_playlist">

        <input
            type="hidden"
            name="nama"
            value="<?= bersihkan($playlist->getNama()) ?>">

        <button
            type="submit"
            class="tombol tombol-garis tombol-bahaya">
            <?= ikon('hapus') ?> Hapus playlist
        </button>

    </form>

</div>


<!-- DAFTAR LAGU -->
<?php if ($playlist->kosong()): ?>

    <!-- Tampilan ketika playlist belum memiliki lagu -->
    <div class="kosong-besar">
        <?= ikon('musik') ?>

        <p>
            Playlist ini masih kosong.
            Tekan Tambah lagu untuk mencari lagu di YouTube.
        </p>
    </div>

<?php else: ?>

    <ol class="daftar-lagu">

        <?php foreach ($playlist->getDaftarLagu() as $nomor => $lagu): ?>

            <li class="baris-lagu">

                <!-- Tombol Play untuk lagu yang dipilih -->
                <a
                    class="tombol-ikon"
                    href="putar.php?nama=<?= urlencode($playlist->getNama()) ?>&mulai=<?= $nomor ?>"
                    aria-label="Putar <?= bersihkan($lagu->getJudul()) ?>"
                    title="Putar lagu ini">

                    <?= ikon('putar') ?>

                </a>


                <!-- Nomor urutan lagu -->
                <span class="nomor">
                    <?= $nomor + 1 ?>
                </span>


                <!-- Thumbnail lagu -->
                <img
                    src="<?= bersihkan($lagu->getGambar()) ?>"
                    alt=""
                    width="64"
                    height="36"
                    loading="lazy">


                <!-- Informasi judul dan artis -->
                <div class="teks">

                    <span class="judul">
                        <?= bersihkan($lagu->getJudul()) ?>
                    </span>

                    <span class="artis">
                        <?= bersihkan($lagu->getArtis()) ?>
                    </span>

                </div>


                <!-- Durasi lagu -->
                <span class="durasi">
                    <?= $lagu->getDurasiTeks() ?>
                </span>


                <!-- Tombol hapus lagu -->
                <form method="post" action="proses.php">

                    <input
                        type="hidden"
                        name="aksi"
                        value="hapus_lagu">

                    <input
                        type="hidden"
                        name="playlist"
                        value="<?= bersihkan($playlist->getNama()) ?>">

                    <input
                        type="hidden"
                        name="videoId"
                        value="<?= bersihkan($lagu->getVideoId()) ?>">

                    <button
                        type="submit"
                        class="tombol-ikon"
                        aria-label="Hapus <?= bersihkan($lagu->getJudul()) ?> dari playlist"
                        title="Hapus lagu">

                        <?= ikon('hapus') ?>

                    </button>

                </form>

            </li>

        <?php endforeach; ?>

    </ol>

<?php endif; ?>


<?php include 'footer.php'; ?>
