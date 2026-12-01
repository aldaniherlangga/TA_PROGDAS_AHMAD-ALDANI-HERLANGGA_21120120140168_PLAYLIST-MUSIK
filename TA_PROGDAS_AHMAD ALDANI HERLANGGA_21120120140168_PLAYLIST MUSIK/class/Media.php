<?php
// class/Media.php
// Modul OOP II: abstract class sebagai induk untuk semua jenis media.

abstract class Media
{
    // protected: bisa dipakai oleh class turunan, tapi tidak dari luar
    protected $judul;
    protected $durasiDetik;

    public function __construct($judul, $durasiDetik)
    {
        $this->judul = $judul;
        $this->durasiDetik = (int) $durasiDetik;
    }

    public function getJudul()
    {
        return $this->judul;
    }

    public function getDurasiDetik()
    {
        return $this->durasiDetik;
    }

    public function getDurasiTeks()
    {
        return formatDurasi($this->durasiDetik);
    }

    // Setiap class turunan wajib membuat method ini sendiri.
    abstract public function getInfo();
}
