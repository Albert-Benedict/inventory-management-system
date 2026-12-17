<?php
// Return value
function jumlah(int $a, int $b) {
    return $a + $b;
}
$x = 5;
$y = 10;
echo "$x +$y = " . jumlah($x, $y), "<br>";

// Return type
function jumlahDesimal(float $a, float $b): float {
    return $a + $b;
}
$p = 5.2;
$q = 10.5;
echo "$p +$q = " . jumlahDesimal($p, $q);