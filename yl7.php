<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="yl7.php" method="POST">
        <label for="kasutaja1">Kasutaja 1:</label>
        <input type="text" name="kasutaja1" id="kasutaja1"><br>
    </form>
</body>
</html>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kasutaja1'])) {
    $kasutaja1 = $_POST['kasutaja1'];
    echo "Kasutaja 1: {$kasutaja1} <br>";
    if (is_numeric($kasutaja1)) {
        echo ($kasutaja1 % 2 == 0) ? "Sisestatud number on paaris." : "Sisestatud number on paaritu.";
    } else {
        echo "Palun sisestage korrektne number.";
    }
}
echo "Kasutaja 1: {$kasutaja1} <br>";
echo ($kasutaja1 !== '' && $kasutaja1 % 2 == 0) ? "Sisestatud number on paaris." : (($kasutaja1 !== '') ? "Sisestatud number on paaritu." : "");