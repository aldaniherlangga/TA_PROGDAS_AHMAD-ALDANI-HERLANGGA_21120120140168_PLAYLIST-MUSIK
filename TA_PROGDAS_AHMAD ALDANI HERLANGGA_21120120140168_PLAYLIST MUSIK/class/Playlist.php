<?php
// class/Playlist.php
// Modul OOP I: class Playlist menyimpan nama dan daftar lagu.

class Playlist
{
    private $nama;
    // Modul Array: daftar lagu disimpan dalam array berisi objek Lagu
    private $daftarLagu = [];

    public function __construct($nama)
    {
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getDaftarLagu()
    {
        return $this->daftarLagu;
    }

    public function jumlahLagu()
    {
        return count($this->daftarLagu);
    }

    public function kosong()
    {
        return $this->jumlahLagu() == 0;
    }

    // Modul Perulangan: memeriksa satu per satu apakah lagu sudah ada.
    public function adaLagu($videoId)
    {
        foreach ($this->daftarLagu as $lagu) {
            if ($lagu->getVideoId() == $videoId) {
                return true;
            }
        }
        return false;
    }

    // Modul Pengkondisian: lagu yang sudah ada tidak boleh ditambah lagi.
    public function tambahLagu(Lagu $lagu)
    {
        if ($this->adaLagu($lagu->getVideoId())) {
            return false;
        }
        $this->daftarLagu[] = $lagu;
        return true;
    }

    public function hapusLagu($videoId)
    {
        foreach ($this->daftarLagu as $indeks => $lagu) {
            if ($lagu->getVideoId() == $videoId) {
                unset($this->daftarLagu[$indeks]);
                // Menyusun ulang indeks array supaya kembali 0, 1, 2, ...
                $this->daftarLagu = array_values($this->daftarLagu);
                return true;
            }
        }
        return false;
    }

    // Modul Perulangan: menjumlahkan durasi semua lagu.
    public function totalDurasiDetik()
    {
        $total = 0;
        foreach ($this->daftarLagu as $lagu) {
            $total += $lagu->getDurasiDetik();
        }
        return $total;
    }

    public function keArray()
    {
        $daftarLaguArray = [];
        foreach ($this->daftarLagu as $lagu) {
            $daftarLaguArray[] = $lagu->keArray();
        }
        return [
            'nama' => $this->nama,
            'lagu' => $daftarLaguArray,
        ];
    }

    public static function dariArray($data)
    {
        $playlist = new Playlist($data['nama']);
        foreach ($data['lagu'] as $dataLagu) {
            $playlist->tambahLagu(Lagu::dariArray($dataLagu));
        }
        return $playlist;
    }
}
