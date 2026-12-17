<?php
// Multidimensional array (2 dimensi)
$mahasiswa = array(
    array("Budi", 18, 3.5),
    array("Cika", 19, 4),
    array("Didi", 19, 3.6),
    array("Eka", 18, 3.9)
);

$jumlah_mahasiswa = count($mahasiswa);
for ($idx = 0; $idx < $jumlah_mahasiswa; $idx++) {
    echo "Mahasiswa$idx:<br>";
    echo "Nama : " . $mahasiswa[$idx][0] . "<br>";
    echo "Umur : " . $mahasiswa[$idx][1] . "<br>";
    echo "GPA  : " . $mahasiswa[$idx][2] . "<br>";
    echo "<br>";
}

echo "<hr>";

// Multidimensional + associative + HTML
$makanan = array(
    "Sayur"  => array("kangkung", "bayam", "tomat", "sawi"),
    "Buah"   => array("anggur", "stroberi", "apel", "kiwi"),
    "Daging" => array("sapi", "ayam", "ikan", "bebek")
);

foreach ($makanan as $mkn => $m) {
    echo "$mkn: <br>";
    echo "<ul>";
    foreach ($m as $data) {
        echo "<li>$data</li>";
    }
    echo "</ul>";
}

echo "<hr>";

// Sorting
$angka = [5, 3, 8, 1];
sort($angka);
echo "sort: " . implode(", ", $angka) . "<br>";     // 1, 3, 5, 8
rsort($angka);
echo "rsort: " . implode(", ", $angka) . "<br>";    // 8, 5, 3, 1

$nilai = ["Budi" => 80, "Cika" => 95, "Andi" => 70];
asort($nilai);
echo "asort: " . implode(", ", array_keys($nilai)) . "<br>";   // Andi, Budi, Cika
arsort($nilai);
echo "arsort: " . implode(", ", array_keys($nilai)) . "<br>";  // Cika, Budi, Andi
ksort($nilai);
echo "ksort: " . implode(", ", array_keys($nilai)) . "<br>";   // Andi, Budi, Cika
krsort($nilai);
echo "krsort: " . implode(", ", array_keys($nilai)) . "<br>";  // Cika, Budi, Andi