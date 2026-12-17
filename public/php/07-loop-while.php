<?php
// while
$x = 1;
while ($x <= 5) {
    echo "nilai dari x:$x <br>";
    $x++;
}

echo "<hr>";

// do while: kondisi false dari awal
$y = 1;
do {
    echo "nilai dari y:$y <br>";
    $y++;
} while ($y < 1);

echo "<hr>";

// while dengan kondisi false dari awal
$z = 1;
while ($z < 1) {
    echo "tidak pernah tampil <br>";
    $z++;
}
echo "selesai";