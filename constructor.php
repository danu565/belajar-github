<?php
class Mobil {
    public $merk;
    public $warna;
    public $tahun;

    // Constructor otomatis dipanggil saat object dibuat
    public function __construct($merk, $warna, $tahun) {
        $this->merk = $merk;
        $this->warna = $warna;
        $this->tahun = $tahun;
    }

    public function jalan() {
        echo "Mobil $this->merk berwarna $this->warna sedang berjalan. Tahun produksi $this->tahun.<br/>";
    }
}

// Membuat object sekaligus isi data
$mobil1 = new Mobil("Toyota", "Merah", 2008);
$mobil1->jalan();

$mobil2 = new Mobil("Honda", "Hitam", 2009);
$mobil2->jalan();
