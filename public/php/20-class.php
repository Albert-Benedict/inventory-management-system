<?php
class Mahasiswa
{
    public string $nama;
    public int $umur;

    public function __construct(string $nama, int $umur)
    {
        $this->nama = $nama;
        $this->umur = $umur;
    }

    public function perkenalan(): string
    {
        return "Halo, nama saya{$this->nama}, umur{$this->umur} tahun.";
    }
}

$budi = new Mahasiswa('Budi', 18);
$cika = new Mahasiswa('Cika', 19);

echo $budi->perkenalan(), "<br>";
echo $cika->perkenalan(), "<br>";

$budi->umur = 20;
echo $budi->perkenalan();