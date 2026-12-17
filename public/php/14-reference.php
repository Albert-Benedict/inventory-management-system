<?php
// Pass by value (bawaan)
function kuadratValue(int $angka) {
    $angka *= $angka;
}

// Pass by reference (pakai tanda &)
function kuadrat(int &$angka) {
    $angka *= $angka;
}

$x = 5;

kuadratValue($x);
echo $x, "<br>";   // 5   (tidak berubah)

kuadrat($x);
echo $x, "<br>";   // 25  (berubah)

kuadrat($x);
echo $x, "<br>";   // 625 (dikuadratkan lagi)