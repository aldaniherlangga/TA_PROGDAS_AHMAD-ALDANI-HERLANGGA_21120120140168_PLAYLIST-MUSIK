<?php
// class/Lagu.php
// Modul OOP I: class dengan property, constructor, dan method.
// Modul OOP II: Lagu adalah turunan (extends) dari Media.

class Lagu extends Media
{
    // private: hanya bisa diakses lewat getter (encapsulation)
    private $videoId;
    private $artis;
    private $gambar;

    public function __construct($videoId, $judul, $artis, $durasiDetik, $gambar = '')
    {
        parent::__construct($judul, $durasiDetik);
        $this->videoId = $videoId;
        $this->artis = $artis;
        $this->gambar = $gambar;
    }

    public function getVideoId()
    {
        return $this->videoId;
    }

    public function getArtis()
    {
        return $this->artis;
    }

    public function getGambar()
    {
        // Kalau gambar kosong, pakai gambar bawaan YouTube dari videoId
        if ($this->gambar == '') {
            return 'https://i.ytimg.com/vi/' . $this->videoId . '/mqdefault.jpg';
        }
        return $this->gambar;
    }

    public function getInfo()
    {
        return $this->judul . ' - ' . $this->artis;
    }

    // Modul Array: mengubah objek menjadi array supaya bisa disimpan ke JSON.
    public function keArray()
    {
        return [
            'videoId' => $this->videoId,
            'judul' => $this->judul,
            'artis' => $this->artis,
            'durasiDetik' => $this->durasiDetik,
            'gambar' => $this->gambar,
        ];
    }

    // Membuat objek Lagu dari array hasil membaca JSON.
    public static function dariArray($data)
    {
        return new Lagu(
            $data['videoId'],
            $data['judul'],
            $data['artis'],
            $data['durasiDetik'],
            $data['gambar'] ?? ''
        );
    }
}
