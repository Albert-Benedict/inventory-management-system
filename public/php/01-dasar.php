<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Dasar</title>
</head>
<body>
    <h1>Hello from HTML</h1>
    <p><?php echo "Hello from PHP"; ?></p>
    <p>Tahun sekarang: <?php echo date('Y'); ?></p>

    <hr>

    <?php
    // ini single line comment
    # ini juga single line comment
    echo "Bagian aktif <br>";

    /*
    ini multiline
    comment
    */

    echo 1 /* + 2 */; //in-line comment
    echo "<br>";
    ?>

    <?php
    echo "selamat", "pagi", "<br>";
    print "selamat pagi <br>";

    $hasil = print "print punya return value<br>";
    echo $hasil;
    ?>
</body>
</html>