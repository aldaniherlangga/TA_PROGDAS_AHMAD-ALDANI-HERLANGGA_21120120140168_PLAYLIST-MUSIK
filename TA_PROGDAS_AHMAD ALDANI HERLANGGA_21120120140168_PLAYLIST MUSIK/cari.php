<?php
// cari.php
// Mencari lagu di YouTube lalu menambahkannya ke playlist.


require_once 'fungsi.php';
session_start();

// Batas jumlah hasil pencarian yang disimpan di session.
const BATAS_CACHE_CARI = 20;

$kataKunci = trim(ambilTeks($_GET, 'q'));
$playlistTujuan = ambilTeks($_GET, 'ke');
$pageToken = ambilTeks($_GET, 'pageToken');

$daftarPlaylist = bacaData();
$hasil = [];
$error = '';
$tokenBerikutnya = '';
$tokenSebelumnya = '';
$sudahMencari = isset($_GET['q']);

if ($sudahMencari) {
    // Menggunakan cache berdasarkan kata kunci dan token halaman.
    $kunciCache = $kataKunci . '|' . $pageToken;

    if (isset($_SESSION['cache_pencarian'][$kunciCache])) {

        $cache = $_SESSION['cache_pencarian'][$kunciCache];

        $hasil = $cache['hasil'];
        $tokenBerikutnya = $cache['nextPageToken'];
        $tokenSebelumnya = $cache['prevPageToken'];

    } else {
        $hasilCari = cariLagu(
            $kataKunci,
            ambilApiKey(),
            $pageToken
        );

        if (is_string($hasilCari)) {
            $error = $hasilCari;
        } else {
            $hasil = $hasilCari['hasil'];
            $tokenBerikutnya = $hasilCari['nextPageToken'];
            $tokenSebelumnya = $hasilCari['prevPageToken'];

            // Menyimpan hasil agar tidak perlu meminta API lagi.
            $_SESSION['cache_pencarian'][$kunciCache] = $hasilCari;

            // Kalau cache sudah melebihi batas, hasil paling lama dibuang.
            while (count($_SESSION['cache_pencarian']) > BATAS_CACHE_CARI) {
                array_shift($_SESSION['cache_pencarian']);
            }
        }
    }
}

$judulHalaman = 'Cari Lagu';
$menuAktif = 'cari';
include 'header.php';
?>

<h1>Cari lagu</h1>
<p class="info">Lagu diambil dari YouTube. Pilih playlist tujuan, lalu tekan Tambah.</p>

<form class="form-baris" method="get" action="cari.php" role="search"
      onsubmit="var t = this.querySelector('button'); t.disabled = true; t.textContent = 'Mencari...';">
    <?php if ($playlistTujuan != ''): ?>
        <input type="hidden" name="ke" value="<?= bersihkan($playlistTujuan) ?>">
    <?php endif; ?>
    <div class="kolom">
        <label for="q">Judul lagu atau nama artis</label>
        <input type="search" id="q" name="q" value="<?= bersihkan($kataKunci) ?>" placeholder="Contoh: Sheila on 7 Dan" required>
    </div>
    <button type="submit" class="tombol tombol-utama"><?= ikon('cari') ?>Cari</button>
</form>

<?php if ($error != ''): ?>
    <div class="pesan pesan-gagal" role="status"><?= bersihkan($error) ?></div>
<?php endif; ?>

<?php if (!$sudahMencari): ?>
    <div class="kosong-besar">
        <?= ikon('cari') ?>
        <p>Ketik judul lagu atau nama artis, lalu tekan Cari. Muncul sampai 10 hasil.</p>
    </div>
<?php endif; ?>

<?php if (count($hasil) > 0): ?>
    <h2>Hasil untuk "<?= bersihkan($kataKunci) ?>"</h2>

    <?php if (count($daftarPlaylist) == 0): ?>
        <div class="pesan pesan-gagal">Belum ada playlist untuk menampung lagu. <a href="index.php">Buat playlist dulu di Beranda</a>.</div>
    <?php endif; ?>

    <ol class="daftar-lagu">
        <?php foreach ($hasil as $lagu): ?>
            <li class="baris-lagu tanpa-nomor">
                <img src="<?= bersihkan($lagu->getGambar()) ?>" alt="" width="64" height="36" loading="lazy">
                <div class="teks">
                    <span class="judul"><?= bersihkan($lagu->getJudul()) ?></span>
                    <span class="artis"><?= bersihkan($lagu->getArtis()) ?></span>
                </div>
                <span class="durasi"><?= $lagu->getDurasiTeks() ?></span>
                <?php if (count($daftarPlaylist) > 0): ?>
                    <form method="post" action="proses.php">
                        <input type="hidden" name="aksi" value="tambah_lagu">
                        <input type="hidden" name="q" value="<?= bersihkan($kataKunci) ?>">
                        <input type="hidden" name="pageToken" value="<?= bersihkan($pageToken) ?>">
                        <input type="hidden" name="videoId" value="<?= bersihkan($lagu->getVideoId()) ?>">
                        <input type="hidden" name="judul" value="<?= bersihkan($lagu->getJudul()) ?>">
                        <input type="hidden" name="artis" value="<?= bersihkan($lagu->getArtis()) ?>">
                        <input type="hidden" name="durasiDetik" value="<?= $lagu->getDurasiDetik() ?>">
                        <input type="hidden" name="gambar" value="<?= bersihkan($lagu->getGambar()) ?>">
                        <select name="playlist" aria-label="Playlist tujuan untuk <?= bersihkan($lagu->getJudul()) ?>">
                            <?php foreach ($daftarPlaylist as $playlist): ?>
                                <option value="<?= bersihkan($playlist->getNama()) ?>" <?= $playlist->getNama() == $playlistTujuan ? 'selected' : '' ?>><?= bersihkan($playlist->getNama()) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="tombol tombol-utama"><?= ikon('tambah') ?>Tambah</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    
    </ol>

    <?php if ($tokenSebelumnya != '' || $tokenBerikutnya != ''): ?>
        <div class="aksi">
            <?php if ($tokenSebelumnya != ''): ?>
                <a class="tombol tombol-garis"
                   href="cari.php?<?= bersihkan(http_build_query(['q' => $kataKunci, 'ke' => $playlistTujuan, 'pageToken' => $tokenSebelumnya])) ?>">
                    &larr; Sebelumnya
                </a>
            <?php endif; ?>

            <?php if ($tokenBerikutnya != ''): ?>
                <a class="tombol tombol-utama"
                   href="cari.php?<?= bersihkan(http_build_query(['q' => $kataKunci, 'ke' => $playlistTujuan, 'pageToken' => $tokenBerikutnya])) ?>">
                    Berikutnya &rarr;
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>


<?php include 'footer.php'; ?>
