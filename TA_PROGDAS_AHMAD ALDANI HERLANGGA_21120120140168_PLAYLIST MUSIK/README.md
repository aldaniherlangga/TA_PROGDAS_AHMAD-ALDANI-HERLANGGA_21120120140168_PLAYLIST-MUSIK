# Pemutar Playlist Musik

Tugas Akhir Praktikum Pemrograman Dasar 2026

Ahmad Aldani H (2112012014016)

Aplikasi web PHP untuk membuat playlist musik. Lagu dicari dari YouTube dan diputar langsung di halaman.

## Fitur

- Cari lagu berdasarkan judul atau nama artis.
- Buat dan hapus playlist, tambah dan hapus lagu.
- Putar semua lagu di playlist secara berurutan, lengkap dengan total durasi.

## Modul Praktikum yang Dipakai

Penjelasan cara kerja dan potongan kode setiap modul ada di [docs/CARA-KERJA.md](docs/CARA-KERJA.md).

| Modul | Letak |
|---|---|
| Variabel, Tipe Data, Array | property class, `$daftarLagu`, data JSON |
| Pengkondisian | `proses.php`, `Playlist::tambahLagu()`, `cariLagu()` |
| Perulangan | `Playlist::totalDurasiDetik()`, `buatUrlPlayer()`, semua halaman |
| Function dan Method | `fungsi.php`, method di semua class |
| OOP I | `class/Lagu.php`, `class/Playlist.php`, `class/Antrean.php` |
| OOP II | `class/Media.php` (abstract), `Lagu extends Media`, property private/protected |
| Queue | `class/Antrean.php`, dipakai di `buatUrlPlayer()` |
| GUI | `index.php`, `playlist.php`, `cari.php`, `putar.php` |

## Cara Menjalankan di XAMPP (Windows)

1. Pasang XAMPP, lalu jalankan Apache dari XAMPP Control Panel.
2. Salin folder project ini ke `C:\xampp\htdocs\`, misalnya menjadi `C:\xampp\htdocs\pemutar-musik`.
3. Salin `config.contoh.php` menjadi `config.php`, lalu isi API key (lihat bagian berikut).
4. Buka `http://localhost/pemutar-musik/` di browser.

Tanpa XAMPP, cukup dengan PHP: buka terminal di folder project, jalankan `php -S localhost:8000`, lalu buka `http://localhost:8000`.

## Membuat API Key YouTube

1. Buka https://console.cloud.google.com dan masuk dengan akun Google.
2. Buat project baru.
3. Buka **APIs & Services > Library**, cari **YouTube Data API v3**, lalu klik **Enable**.
4. Buka **APIs & Services > Credentials**, klik **Create Credentials > API key**.
5. Salin key ke `config.php`: `const YOUTUBE_API_KEY = 'key-kamu';`

Kuota gratis 10.000 unit per hari. Satu pencarian memakai sekitar 101 unit, jadi cukup untuk sekitar 98 pencarian sehari.

## Uji Otomatis

```
php tes/tes.php
```

Hasil yang benar diakhiri `Semua uji OK`.

## Catatan

- Aplikasi butuh internet untuk mencari dan memutar lagu.
- Browser biasanya memblokir autoplay, jadi tekan Play di player untuk mulai.
- Data playlist disimpan di `data/playlist.json`.
