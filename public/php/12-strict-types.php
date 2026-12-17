<?php
declare(strict_types=1);

function umur(int $angka = 5) {
    echo "Hari ini umurnya$angka tahun!<br>";
}

umur();         // memakai default: 5
umur(10);       // 10
umur("Budi");   // ERROR: bukan integer