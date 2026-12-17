<?php
$buah = array("anggur", "stroberi", "apel", "kiwi");
$jenis_buah = count($buah);

$buah[2] = "melon";   // mengganti elemen index 2

for ($idx = 0; $idx < $jenis_buah; $idx++) {
    echo "Index=$idx, Value=$buah[$idx]<br>";
}

echo "<hr>";

$buah[] = "mangga";   // menambah elemen baru di akhir
echo "Jumlah buah sekarang: " . count($buah);