<?php
//Deklarasi variable
$a = 5;
$b = "Ini cara mendeklarasikan variable";

// Operation
$x = 2;
$y = 3;
echo $x + $y, "<br>";

$nama = "Budi";
$umur = 4;
echo "$nama berumur $umur <br>";
echo $nama, " berumur ", $umur;
echo $nama, " berumur ", $umur, "<br>";
echo $nama . " berumur " . $umur . "<br>";
echo '$nama berumur $umur <br>';

$nama = "Cika";
echo $nama, "<br>";

$data = "Budi";
echo $data, "<br>";
$data = 18;
echo $data, "<br>";

$nama1 = "Budi";
$nama2 = $nama1;
echo $nama2, "<br>";

echo "<hr>";

$teks = 'Andi';
$bilangan = 6;
$desimal = 4.2;
$aktif = true;
$kampus = array("KMG", "ALS", "BDG", "MLG");
$mahasiswa = array("Budi", 18, 3.5, "BDG");
$kosong = null;

echo '<pre>';
var_dump($teks);
var_dump($bilangan);
var_dump($desimal);
var_dump($aktif);
var_dump($kampus);
var_dump($mahasiswa);
var_dump($kosong);
echo "</pre>";