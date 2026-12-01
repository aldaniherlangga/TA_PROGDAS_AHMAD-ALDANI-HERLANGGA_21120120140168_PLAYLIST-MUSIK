<?php
// proses.php
// Menerima semua form, mengubah data, lalu kembali ke halaman asal.

require_once 'fungsi.php';
session_start();

// Halaman ini hanya menerima kiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$aksi = ambilTeks($_POST, 'aksi');
$daftarPlaylist = bacaData();
$tujuan = 'index.php';

// Modul Pengkondisian: menentukan apa yang dikerjakan berdasarkan aksi
if ($aksi == 'buat_playlist') {
    $nama = trim(ambilTeks($_POST, 'nama'));

    if ($nama == '') {
        setPesan('Nama playlist tidak boleh kosong', 'gagal');
    } elseif (isset($daftarPlaylist[$nama])) {
        setPesan('Playlist dengan nama itu sudah ada', 'gagal');
    } else {
        $daftarPlaylist[$nama] = new Playlist($nama);
        simpanData($daftarPlaylist);
        setPesan('Playlist "' . $nama . '" dibuat');
    }

} elseif ($aksi == 'hapus_playlist') {
    $nama = ambilTeks($_POST, 'nama');

    if (!isset($daftarPlaylist[$nama])) {
        setPesan('Playlist tidak ditemukan', 'gagal');
    } else {
        unset($daftarPlaylist[$nama]);
        simpanData($daftarPlaylist);
        setPesan('Playlist "' . $nama . '" dihapus');
    }

} elseif ($aksi == 'tambah_lagu') {
    $namaPlaylist = ambilTeks($_POST, 'playlist');
    $videoId = ambilTeks($_POST, 'videoId');
    // Kembali ke hasil pencarian yang sama, termasuk halamannya
    $tujuan = 'cari.php?' . http_build_query([
        'q' => ambilTeks($_POST, 'q'),
        'ke' => $namaPlaylist,
        'pageToken' => ambilTeks($_POST, 'pageToken'),
    ]);

    if (!isset($daftarPlaylist[$namaPlaylist])) {
        setPesan('Pilih playlist tujuan dulu', 'gagal');
    } elseif (!preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
        // videoId YouTube selalu 11 karakter
        setPesan('Data lagu tidak valid', 'gagal');
    } else {
        $lagu = new Lagu(
            $videoId,
            trim(ambilTeks($_POST, 'judul')),
            trim(ambilTeks($_POST, 'artis')),
            (int) ambilTeks($_POST, 'durasiDetik'),
            ambilTeks($_POST, 'gambar')
        );

        if ($daftarPlaylist[$namaPlaylist]->tambahLagu($lagu)) {
            simpanData($daftarPlaylist);
            setPesan('Lagu ditambahkan ke "' . $namaPlaylist . '"');
        } else {
            setPesan('Lagu sudah ada di playlist', 'gagal');
        }
    }

} elseif ($aksi == 'hapus_lagu') {
    $namaPlaylist = ambilTeks($_POST, 'playlist');
    $videoId = ambilTeks($_POST, 'videoId');
    $tujuan = 'playlist.php?nama=' . urlencode($namaPlaylist);

    if (!isset($daftarPlaylist[$namaPlaylist])) {
        setPesan('Playlist tidak ditemukan', 'gagal');
        $tujuan = 'index.php';
    } elseif ($daftarPlaylist[$namaPlaylist]->hapusLagu($videoId)) {
        simpanData($daftarPlaylist);
        setPesan('Lagu dihapus dari playlist');
    } else {
        setPesan('Lagu tidak ditemukan di playlist', 'gagal');
    }
} else {
    setPesan('Aksi tidak dikenal', 'gagal');
}

header('Location: ' . $tujuan);
exit;
