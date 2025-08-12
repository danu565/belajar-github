<?php
class Mobilss {
    public $merk;
    public $warna;
    public $tahun;

    public function jalan() {
        echo "Mobil $this->merk berwarna $this->warna sedang berjalan. Mobil ini diproduksi tahun $this->tahun PHP_EOL";
    }
}

$mobil1 = new Mobil();
$mobil1->merk = "Toyota";
$mobil1->warna = "Merah";
$mobil1->tahun = "2008";
$mobil1->jalan();

$mobil2 = new Mobil();
$mobil2->merk = "Pajero";
$mobil2->warna = "Hitam";
$mobil2->tahun = "2009";
$mobil2->jalan();
?>
