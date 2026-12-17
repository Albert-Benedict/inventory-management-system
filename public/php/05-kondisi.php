<?php
$x = 10;

if ($x < 10) {
    echo 'nilai x lebih kecil dari 10';
} elseif ($x == 10) {
    echo 'nilai x sama dengan 10';
} else {
    echo 'nilai x lebih besar dari 10';
}

echo '<hr>';

// Beberapa kondisi sekaligus dengan operator logical
if ($x > 8 && $x < 12) {
    echo 'x lebih besar dari 8 dan lebih kecil dari 12';
} else {
    echo 'x lebih kecil dari 8 atau lebih besar dari 12';
}