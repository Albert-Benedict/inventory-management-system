<?php
// break: keluar dari loop
$x = 1;
while ($x <= 10) {
    echo "nilai dari x:$x <br>";
    $x++;
    if ($x % 4 == 0) {
        break; // apabila x kelipatan 4
    }
}
echo "sudah keluar dari loop";

echo "<hr>";

// continue: lompati satu putaran
$y = 0;
while ($y < 10) {
    $y++;
    if ($y % 4 == 0) {
        continue; // apabila y kelipatan 4
    }
    echo "nilai dari y:$y <br>";
}
echo "sudah keluar dari loop";