<?php
$mahasiswa = array(
    "nama" => "Budi",
    "umur" => 18,
    "GPA"  => 3.5
);

$mahasiswa["umur"] = 19;   // mengubah nilai berdasarkan key

foreach ($mahasiswa as $mhs => $mhs_data) {
    echo "Key=$mhs, Value=$mhs_data<br>";
}

echo "<hr>";
echo "Nama: " . $mahasiswa["nama"] . "<br>";
echo "Umur:{$mahasiswa['umur']}";