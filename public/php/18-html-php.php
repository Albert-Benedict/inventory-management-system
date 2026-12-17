<?php
$mahasiswa = [
    ['nama' => 'Budi', 'umur' => 18, 'gpa' => 3.5],
    ['nama' => 'Cika', 'umur' => 19, 'gpa' => 4.0],
    ['nama' => 'Didi', 'umur' => 19, 'gpa' => 3.6],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>GPA</th>
        </tr>
        <?php foreach ($mahasiswa as $index => $m): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars($m['nama']) ?></td>
            <td><?= $m['umur'] ?></td>
            <td><?= $m['gpa'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>