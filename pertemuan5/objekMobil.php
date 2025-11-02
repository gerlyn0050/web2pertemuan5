<?php
require_once "Mobil.php";
require_once "MobilSport.php";

//objek mobil
$brio = new Mobil("Brio", "Honda", 2020);
echo $brio->infoMobil();

//objek mobilsport
$lambo = new MobilSport("Lamborgini", "Lamborgini", 2020);
echo $lambo->infoMobil();
echo $lambo->jalankanTurbo();

//$mobilSatu = new Mobil("Brio", "Honda", 2020);
//$mobilDua = new Mobil("Kijang", "toyoto", 1990);

//menamppilkan data mobil
//echo "Nama : $mobilSatu->nama <br>";
//echo "Merk : $mobilSatu->merk <br>";
//echo "Tahun : $mobilSatu->tahun <br>";

//$mobilSatu->tambahKecepatan();

//$mobilDua->tahun = "1990";

//echo "Nama : $mobilDua->nama <br>";
//echo "Merk : $mobilDua->merk <br>";
//echo "Tahun : $mobilDua->tahun <br>";



//var_dump($mobilSatu);
//var_dump($mobilDua);