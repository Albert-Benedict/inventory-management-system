<?php
echo '<pre>';

// Comparison
$x = 5;
$y = "5";
var_dump($x == $y);     // bool(true)   nilai sama
var_dump($x === $y);    // bool(false)  nilai sama, tipe beda (int vs string)
var_dump($x != $y);     // bool(false)
var_dump($x !== $y);    // bool(true)
var_dump($x < 10);      // bool(true)
var_dump($x >= 5);      // bool(true)
var_dump(1 <=> 2);      // int(-1)
var_dump(2 <=> 2);      // int(0)
var_dump(3 <=> 2);      // int(1)

// Logical
$umur  = 20;
$punyaKartu = true;
var_dump($umur >= 17 && $punyaKartu);   // bool(true)   keduanya true
var_dump($umur < 17 || $punyaKartu);    // bool(true)   salah satu true
var_dump(true xor true);                // bool(false)  true, tetapi tidak keduanya
var_dump(!$punyaKartu);                 // bool(false)  kebalikan

// String
$depan = "Budi";
$belakang = "Budiman";
echo $depan . " " . $belakang . "\n";   // Budi Budiman
$kalimat = "Halo";
$kalimat .= " dunia";
echo $kalimat . "\n";                   // Halo dunia

// Array
$a1 = ["a" => 1, "b" => 2];
$a2 = ["b" => 2, "a" => 1];
var_dump($a1 == $a2);                   // bool(true)   pasangan key/nilai sama
var_dump($a1 === $a2);                  // bool(false)  urutan berbeda
var_dump([1, 2] + [3, 4, 5]);           // union: [0]=>1, [1]=>2, [2]=>5

echo '</pre>';