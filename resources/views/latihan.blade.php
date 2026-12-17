<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan HTML di Laravel</title>

    <link rel="stylesheet" href="/css/style.css">

    <style>
    p {
        color: blue;
    }
    table, th, td {
        border: 1px solid black;
    }
    table {
        border-collapse: collapse;
    }
    .kartu {
        border: 1px solid black;
        padding: 10px;
    }
    #judul {
        color: salmon;
    }
    a:hover {
        color: orange;
    }
    #id-1 {
        color: salmon;
    }
    .id-1 {
        color: purple;
    }
    li:first-child {
        color: red;
    }

    li:last-child {
    color: green;
    }

    a:active {
        color: red;
    }
    .rahasia {
        display: none;
        padding: 20px;
        background-color: blue;
        color: white;
    }

    .hover-area:hover .rahasia {
        display: block;
    }
    </style>

</head>
<body>
<h1 id="judul">Profil Saya</h1>
<p>Halo, ini halaman pertamaku di Laravel.</p>
<br>
<hr>
<h2>Paragraf</h2>
Ini teks biasa 1
Ini teks biasa 2
<p>Ini paragraf 1</p>
<p>Ini paragraf 2</p>

<h2>Format Teks</h2>
teks biasa<br>
<b>teks bold</b><br>
<i>teks italic</i><br>
<small>teks small</small><br>
<big>teks big</big>

<h2>Heading</h2>
<h1>Heading 1</h1>
<h2>Heading 2</h2>
<h3>Heading 3</h3>
<h4>Heading 4</h4>
<h5>Heading 5</h5>
<h6>Heading 6</h6>

<img src="/images/logo.png" alt="Logo BNCC" width="150">
<br>

<a href="https://bncc.net/">Kunjungi BNCC</a>
<hr>

<h2>Data Teman</h2>
<table>
    <tr>
        <th>Nama</th>
        <th>Jurusan</th>
    </tr>
    <tr>
        <td>Budi</td>
        <td>Teknik Informatika</td>
    </tr>
</table>
<hr>

<h2>Form Sederhana</h2>
<form>
    <input type="text" placeholder="Nama">
    <br>
    <input type="password" placeholder="Password">
    <br>
    <button type="submit">Kirim</button>
</form>
<hr>

<div>
    <p>Ini isi di dalam div.</p>
</div>

<p style="color: red;">Ini Inline CSS</p>

<div class="kartu">Div kartu</div>
<p class="kartu">Paragraf kartu</p>
<div>Div biasa</div>

<h2>Atribut Tambahan</h2>
<input type="text" placeholder="Tidak bisa diisi" disabled>
<br>
<input type="text" value="Nilai bawaan">
<br>
<input type="submit" value="Kirim Pakai Input">
<br>
<img src="/images/logo.png" alt="Logo BNCC" width="150" height="50">

<h2>Hobi Saya</h2>
<ul>
    <li>Ngoding</li>
    <li>Nonton</li>
    <li>Main game</li>
</ul>

<h2>Langkah Membuat Kopi</h2>
<ol>
    <li>Rebus air</li>
    <li>Masukkan kopi ke gelas</li>
    <li>Tuang air panas</li>
</ol>

<div class="kartu">Halo</div>
Hello
<div class="kartu">Bonjour</div>

<p>
    <span class="kartu">BNCC</span> adalah sebuah UKM di
    <span class="kartu">BINUS University</span> yang bergerak di bidang teknologi.
</p>

<div id="id-1">Div id selector</div>
<p class="id-1">Paragraf class selector</p>
<div>Tidak terkena efeknya</div>
<ul>
    <li>Satu</li>
    <li>Dua</li>
    <li>Tiga</li>
</ul>

<div class="hover-area">
    Hover di sini!
    <p class="rahasia">VIVA BNCC</p>
</div>

</body>
</html>
