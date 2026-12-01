<?php
// class/Antrean.php
// Modul Struktur Data Queue: yang pertama masuk, pertama keluar (FIFO).

class Antrean
{
    private $isi = [];

    // enqueue: masuk dari belakang
    public function masuk($item)
    {
        $this->isi[] = $item;
    }

    // dequeue: keluar dari depan
    public function keluar()
    {
        if ($this->kosong()) {
            return null;
        }
        return array_shift($this->isi);
    }

    public function lihatDepan()
    {
        if ($this->kosong()) {
            return null;
        }
        return $this->isi[0];
    }

    public function kosong()
    {
        return count($this->isi) == 0;
    }

    public function jumlah()
    {
        return count($this->isi);
    }
}
