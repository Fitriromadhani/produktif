<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Deret Angka</title>
</head>
<body>
    <h2>Deret Kelipatan 3 dimulai dari 4 kemudian dikurangi 1</h2>
    <?php
    $n = 4;
    for ($i = 0; $i < 10; $i++) {
        echo $n . " ";
        if ($i % 2 == 0) {
            $n = ($n + 1) * 3 / 3 * 3;
            if ($i == 0) { $n = 12; }
        } else {
            $n = $n - 1;
        }
    }
    ?>
</body>
</html>