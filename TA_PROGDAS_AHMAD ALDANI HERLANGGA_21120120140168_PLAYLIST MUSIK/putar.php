<?php
// putar.php
// Memutar playlist YouTube dan memungkinkan pengguna
// memilih lagu tertentu untuk langsung diputar.

require_once 'fungsi.php';
session_start();

// Mengambil nama playlist dari URL.
$nama = ambilTeks($_GET, 'nama');

// Membaca seluruh data playlist.
$daftarPlaylist = bacaData();

// Memeriksa apakah playlist tersedia.
if (!isset($daftarPlaylist[$nama])) {
    setPesan('Playlist tidak ditemukan', 'gagal');
    header('Location: index.php');
    exit;
}

// Mengambil objek playlist.
$playlist = $daftarPlaylist[$nama];

// Memeriksa apakah playlist kosong.
if ($playlist->kosong()) {
    setPesan('Playlist masih kosong, tambahkan lagu dulu', 'gagal');
    header('Location: playlist.php?nama=' . urlencode($nama));
    exit;
}

// Mengambil indeks lagu yang ingin diputar.
// Default adalah lagu pertama (indeks 0).
$mulai = (int) ambilTeks($_GET, 'mulai');

// Memastikan indeks lagu valid.
if ($mulai < 0 || $mulai >= $playlist->jumlahLagu()) {
    $mulai = 0;
}

// Membuat URL YouTube Player berdasarkan lagu pilihan.
$urlPlayer = buatUrlPlayer($playlist, $mulai);

// Urutan lagu yang sama dengan urutan di player.
$urutan = urutanPutar($playlist, $mulai);

// Mengatur informasi halaman.
$judulHalaman = 'Putar ' . $playlist->getNama();
$playlistAktif = $playlist->getNama();

include 'header.php';
?>

<div class="halaman-putar">

    <!-- BAGIAN PLAYER -->
    <section class="panggung">

        <div class="player">
            <iframe
                src="<?= bersihkan($urlPlayer) ?>"
                width="1280"
                height="720"
                title="Player YouTube untuk playlist <?= bersihkan($playlist->getNama()) ?>"
                allow="autoplay; encrypted-media; picture-in-picture"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen>
            </iframe>
        </div>

        <p class="jenis">Sedang memutar playlist</p>

        <h1><?= bersihkan($playlist->getNama()) ?></h1>

        <p class="info">
            <?= $playlist->jumlahLagu() ?> lagu
            · total <?= formatDurasi($playlist->totalDurasiDetik()) ?>
        </p>

        <p class="petunjuk">
            Pilih lagu pada daftar antrean untuk langsung memutarnya.
            Lagu berikutnya dapat diputar melalui kontrol YouTube Player.
        </p>

        <div class="aksi">
            <a
                class="tombol tombol-garis"
                href="playlist.php?nama=<?= urlencode($playlist->getNama()) ?>">
                Kembali ke playlist
            </a>
        </div>

    </section>


    <!-- BAGIAN DAFTAR ANTREAN -->
    <section class="antrean" aria-labelledby="judul-antrean">

        <h2 id="judul-antrean">Urutan putar</h2>

        <ol class="daftar-lagu">

            <?php foreach ($urutan as $nomor => $lagu): ?>

                <li class="baris-lagu<?= $nomor == $mulai ? ' sedang-diputar' : '' ?>"<?= $nomor == $mulai ? ' aria-current="true"' : '' ?>>

                    <!-- Tombol Play lagu pilihan -->
                    <a
                        class="tombol-ikon"
                        href="putar.php?nama=<?= urlencode($playlist->getNama()) ?>&mulai=<?= $nomor ?>"
                        aria-label="Putar <?= bersihkan($lagu->getJudul()) ?>"
                        title="Putar lagu ini">

                        <?= ikon('putar') ?>

                    </a>

                    <!-- Nomor lagu -->
                    <span class="nomor">
                        <?= $nomor + 1 ?>
                    </span>

                    <!-- Gambar lagu -->
                    <img
                        src="<?= bersihkan($lagu->getGambar()) ?>"
                        alt=""
                        width="64"
                        height="36"
                        loading="lazy">

                    <!-- Judul dan artis -->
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

                </li>

            <?php endforeach; ?>

        </ol>

    </section>

</div>

<?php include 'footer.php'; ?>
