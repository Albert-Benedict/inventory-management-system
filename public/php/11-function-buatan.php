<?php
// 1. Deklarasi function (tanpa argument)
function pesan() {
    echo "Hello World!<br>";
}
pesan();

// 2. Function dengan argument
function sapa($nama1, $nama2) {
    echo "Halo$nama1$nama2!<br>";
}
sapa("Budi", "Budiman");

// 3. Function dengan nilai default argument
function salam($nama1 = "Wawan", $nama2 = "Wawanto") {
    echo "Halo$nama1$nama2!<br>";
}
salam("Budi", "Budiman");
salam("Dika", "Setiawan");
salam();