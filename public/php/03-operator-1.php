<?php
// Arithmetic
$a = 10;
$b = 3;
echo $a + $b, "<br>";    // 13
echo $a - $b, "<br>";    // 7
echo $a * $b, "<br>";    // 30
echo $a / $b, "<br>";    // 3.3333333333333
echo $a % $b, "<br>";    // 1
echo $a ** $b, "<br>";   // 1000
echo "<hr>";

// Increment dan Decrement
$x = 5;
echo $x++, "<br>";       // 5  (menampilkan dulu, baru ditambah 1)
echo $x, "<br>";         // 6
echo ++$x, "<br>";       // 7  (ditambah 1 dulu, baru ditampilkan)
echo $x--, "<br>";       // 7  (menampilkan dulu, baru dikurangi 1)
echo --$x, "<br>";       // 5  (dikurangi 1 dulu, baru ditampilkan)
echo "<hr>";

// Assignment
$n = 10;
$n += 5;  echo $n, "<br>";   // 15
$n -= 3;  echo $n, "<br>";   // 12
$n *= 2;  echo $n, "<br>";   // 24
$n /= 4;  echo $n, "<br>";   // 6
$n %= 4;  echo $n, "<br>";   // 2