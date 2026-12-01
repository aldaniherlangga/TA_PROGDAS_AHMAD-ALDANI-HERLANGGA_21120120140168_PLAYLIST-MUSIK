<?php
// fungsi.php
// Kumpulan function bantu yang dipakai di semua halaman.

require_once __DIR__ . '/class/Media.php';
require_once __DIR__ . '/class/Lagu.php';
require_once __DIR__ . '/class/Playlist.php';
require_once __DIR__ . '/class/Antrean.php';

// Lokasi file penyimpanan data playlist.
const FILE_DATA = __DIR__ . '/data/playlist.json';

// ==========================================
// FORMAT DURASI
// ==========================================

// Mengubah detik menjadi teks durasi.
function formatDurasi($detik)
{
    $jam = intdiv($detik, 3600);
    $menit = intdiv($detik % 3600, 60);
    $sisaDetik = $detik % 60;

    if ($jam > 0) {
        return $jam . ':' . sprintf('%02d:%02d', $menit, $sisaDetik);
    }

    return sprintf('%02d:%02d', $menit, $sisaDetik);
}

// Mengubah durasi YouTube menjadi detik.
function durasiYoutubeKeDetik($teks)
{
    $jam = 0;
    $menit = 0;
    $detik = 0;

    if (preg_match('/(\d+)H/', $teks, $cocok)) {
        $jam = (int) $cocok[1];
    }

    if (preg_match('/(\d+)M/', $teks, $cocok)) {
        $menit = (int) $cocok[1];
    }

    if (preg_match('/(\d+)S/', $teks, $cocok)) {
        $detik = (int) $cocok[1];
    }

    return $jam * 3600 + $menit * 60 + $detik;
}

// ==========================================
// KEAMANAN TEKS
// ==========================================

// Mengamankan teks sebelum ditampilkan di HTML.
function bersihkan($teks)
{
    return htmlspecialchars(trim((string) $teks), ENT_QUOTES, 'UTF-8');
}

// ==========================================
// MEMBACA INPUT
// ==========================================

// Mengambil satu nilai teks dari $_GET atau $_POST.
// Kalau nilainya bukan teks (misalnya array dari ?q[]=x), dianggap kosong.
function ambilTeks($sumber, $kunci)
{
    if (!isset($sumber[$kunci]) || !is_string($sumber[$kunci])) {
        return '';
    }

    return $sumber[$kunci];
}

// ==========================================
// URUTAN PUTAR DAN URL YOUTUBE PLAYER
// ==========================================

// Modul Queue: menyusun urutan putar mulai dari lagu yang dipilih.
// Hasilnya array dengan kunci indeks asli lagu di playlist.
function urutanPutar($playlist, $mulai = 0)
{
    // Mengambil semua lagu dalam playlist.
    $daftarLagu = $playlist->getDaftarLagu();

    $jumlahLagu = count($daftarLagu);

    // Memastikan indeks lagu valid.
    $mulai = (int) $mulai;

    if ($mulai < 0 || $mulai >= $jumlahLagu) {
        $mulai = 0;
    }

    // Semua lagu dimasukkan ke antrean, dimulai dari lagu pilihan,
    // lalu lagu sebelumnya menyusul di belakang.
    $antrean = new Antrean();

    for ($i = 0; $i < $jumlahLagu; $i++) {
        $indeks = ($mulai + $i) % $jumlahLagu;

        $antrean->masuk($indeks);
    }

    // Lagu dikeluarkan satu per satu sesuai urutan masuk (FIFO).
    $urutan = [];

    while (!$antrean->kosong()) {
        $indeks = $antrean->keluar();

        $urutan[$indeks] = $daftarLagu[$indeks];
    }

    return $urutan;
}

// Menyusun URL player berdasarkan lagu yang dipilih.
function buatUrlPlayer($playlist, $mulai = 0)
{
    $urutanId = [];

    foreach (urutanPutar($playlist, $mulai) as $lagu) {
        $urutanId[] = $lagu->getVideoId();
    }

    // Memeriksa apakah playlist kosong.
    if (count($urutanId) == 0) {
        return '';
    }

    // Semua videoId dikirim lewat parameter playlist sesuai urutan antrean.
    // Player YouTube mengabaikan video di alamat utama (embed/<id>) kalau
    // parameter playlist diisi, jadi alamat utama sengaja dikosongkan.
    return 'https://www.youtube.com/embed?playlist=' .
        implode(',', array_map('rawurlencode', $urutanId));
}
// ==========================================
// MEMBACA DATA PLAYLIST
// ==========================================

// Membaca semua playlist dari file JSON.
function bacaData($file = FILE_DATA)
{
    if (!file_exists($file)) {
        return [];
    }

    $data = json_decode(file_get_contents($file), true);

    if (!is_array($data)) {
        return [];
    }

    $daftarPlaylist = [];

    foreach ($data as $dataPlaylist) {
        $playlist = Playlist::dariArray($dataPlaylist);
        $daftarPlaylist[$playlist->getNama()] = $playlist;
    }

    return $daftarPlaylist;
}

// ==========================================
// MENYIMPAN DATA PLAYLIST
// ==========================================

// Menyimpan semua playlist ke file JSON.
function simpanData($daftarPlaylist, $file = FILE_DATA)
{
    $data = [];

    foreach ($daftarPlaylist as $nama => $playlist) {
        $data[$nama] = $playlist->keArray();
    }

    $folder = dirname($file);

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    return file_put_contents($file, $json) !== false;
}

// ==========================================
// PESAN NOTIFIKASI
// ==========================================

// Menyimpan pesan untuk halaman berikutnya.
function setPesan($teks, $jenis = 'sukses')
{
    $_SESSION['pesan'] = [
        'teks' => $teks,
        'jenis' => $jenis
    ];
}

// Mengambil pesan dan menghapusnya.
function ambilPesan()
{
    if (!isset($_SESSION['pesan'])) {
        return null;
    }

    $pesan = $_SESSION['pesan'];

    unset($_SESSION['pesan']);

    return $pesan;
}

// ==========================================
// YOUTUBE API
// ==========================================

// Membaca API key dari config.php.
function ambilApiKey()
{
    $fileConfig = __DIR__ . '/config.php';

    if (!file_exists($fileConfig)) {
        return '';
    }

    require_once $fileConfig;

    if (!defined('YOUTUBE_API_KEY')) {
        return '';
    }

    return trim(YOUTUBE_API_KEY);
}

// Mengambil data JSON dari internet.
function ambilJson($url)
{
    $konteks = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ]);

    $isi = @file_get_contents($url, false, $konteks);

    if ($isi === false) {
        return null;
    }

    $data = json_decode($isi, true);

    if (!is_array($data)) {
        return null;
    }

    return $data;
}

// ==========================================
// MENCARI LAGU DI YOUTUBE
// ==========================================


function cariLagu($kataKunci, $apiKey, $pageToken = '')
{
    $kataKunci = trim($kataKunci);

    if ($kataKunci == '') {
        return 'Kata kunci tidak boleh kosong';
    }

    if ($apiKey == '') {
        return 'API key belum diisi di config.php';
    }

    // Langkah 1: mencari video YouTube.
    $parameterCari = [
        'part' => 'snippet',
        'type' => 'video',
        'videoEmbeddable' => 'true',
        'maxResults' => 10,
        'q' => $kataKunci,
        'key' => $apiKey,
    ];

    // Jika tersedia, gunakan token halaman berikutnya.
    if ($pageToken != '') {
        $parameterCari['pageToken'] = $pageToken;
    }

    $urlCari = 'https://www.googleapis.com/youtube/v3/search?' .
        http_build_query($parameterCari);

    $hasilCari = ambilJson($urlCari);

    if ($hasilCari === null) {
        return 'Gagal menghubungi YouTube';
    }

    if (isset($hasilCari['error'])) {
        return 'YouTube menolak permintaan: ' .
            $hasilCari['error']['message'];
    }

    if (empty($hasilCari['items'])) {
        return 'Lagu tidak ditemukan';
    }

    $daftarId = [];

    foreach ($hasilCari['items'] as $item) {
        $daftarId[] = $item['id']['videoId'];
    }

    // Langkah 2: mengambil durasi video.
    $urlDetail = 'https://www.googleapis.com/youtube/v3/videos?' .
        http_build_query([
            'part' => 'contentDetails',
            'id' => implode(',', $daftarId),
            'key' => $apiKey,
        ]);

    $hasilDetail = ambilJson($urlDetail);

    if ($hasilDetail === null) {
        return 'Gagal menghubungi YouTube';
    }

    $durasi = [];

    foreach ($hasilDetail['items'] ?? [] as $item) {
        $durasi[$item['id']] =
            durasiYoutubeKeDetik($item['contentDetails']['duration']);
    }

    // Langkah 3: membuat objek lagu.
    $daftarLagu = [];

    foreach ($hasilCari['items'] as $item) {
        $videoId = $item['id']['videoId'];

        $daftarLagu[] = new Lagu(
            $videoId,
            html_entity_decode($item['snippet']['title'], ENT_QUOTES, 'UTF-8'),
            html_entity_decode($item['snippet']['channelTitle'], ENT_QUOTES, 'UTF-8'),
            $durasi[$videoId] ?? 0,
            $item['snippet']['thumbnails']['medium']['url'] ?? ''
        );
    }

    // Mengembalikan lagu beserta token halaman berikutnya dan sebelumnya.
    return [
        'hasil' => $daftarLagu,
        'nextPageToken' => $hasilCari['nextPageToken'] ?? '',
        'prevPageToken' => $hasilCari['prevPageToken'] ?? ''
    ];
}

// ==========================================
// IKON SVG
// ==========================================

function ikon($nama)
{
    $bentuk = [
        'rumah' => '<path d="M12 3 2 11h3v9h5v-6h4v6h5v-9h3z"/>',
        'cari' => '<path fill-rule="evenodd" d="M10 3a7 7 0 0 1 5.6 11.2l5.1 5.1-1.4 1.4-5.1-5.1A7 7 0 1 1 10 3zm0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10z"/>',
        'putar' => '<path d="M8 5v14l11-7z"/>',
        'hapus' => '<path d="M9 3h6l1 2h4v2H4V5h4zm-3 6h12l-1 12H7z"/>',
        'tambah' => '<path d="M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6z"/>',
        'musik' => '<path d="M9 3v11.3A3.5 3.5 0 1 0 11 17.5V7h6V3z"/>',
    ];

    if (!isset($bentuk[$nama])) {
        return '';
    }

    return '<svg class="ikon" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false">'
        . $bentuk[$nama] . '</svg>';
}

// ==========================================
// GAMBAR SAMPUL PLAYLIST
// ==========================================

// Menampilkan gambar lagu untuk sampul.
function gambarSampul($lagu, $utama = false)
{
    if ($utama) {
        $cara = 'fetchpriority="high"';
    } else {
        $cara = 'loading="lazy"';
    }

    return '<img src="' . bersihkan($lagu->getGambar()) .
        '" alt="" width="320" height="180" ' . $cara . '>';
}

// Menyusun sampul playlist dari gambar lagu.
function sampulPlaylist($playlist, $utama = false)
{
    $daftarLagu = $playlist->getDaftarLagu();

    // Jika playlist kosong.
    if (count($daftarLagu) == 0) {
        preg_match('/./u', $playlist->getNama(), $cocok);

        $huruf = strtoupper($cocok[0] ?? '?');

        return '<div class="sampul sampul-kosong" aria-hidden="true">' .
            bersihkan($huruf) . '</div>';
    }

    // Jika lagu kurang dari empat.
    if (count($daftarLagu) < 4) {
        return '<div class="sampul">' .
            gambarSampul($daftarLagu[0], $utama) .
            '</div>';
    }

    // Jika lagu empat atau lebih.
    $html = '<div class="sampul sampul-mosaik">';

    for ($i = 0; $i < 4; $i++) {
        $html .= gambarSampul($daftarLagu[$i], $utama);
    }

    return $html . '</div>';
}
