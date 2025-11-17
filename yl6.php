<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
    Kasutaja 1: <input type="number" name="kasutaja1"><br>
    Kasutaja 2: <input type="number" name="kasutaja2"><br>  
    Kasutaja 3: <input type="number" name="kasutaja3"><br>  
<input type="submit" value="Saada andmed"><br>
    </form>
    
</body>
</html>


<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kasutaja1']) && isset($_POST['kasutaja2']) && isset($_POST['kasutaja3'])) {
    $kasutaja1 = $_POST['kasutaja1'];
    $kasutaja2 = $_POST['kasutaja2'];
    $kasutaja3 = $_POST['kasutaja3'];

    echo "Kasutaja 1: {$kasutaja1} <br>Kasutaja 2: {$kasutaja2} <br>Kasutaja 3: {$kasutaja3} <br>";

    if ($kasutaja1 >= $kasutaja2 && $kasutaja1 >= $kasutaja3) {
        echo "Suurim number on: {$kasutaja1}";
    } elseif ($kasutaja2 >= $kasutaja1 && $kasutaja2 >= $kasutaja3) {
        echo "Suurim number on: {$kasutaja2}";
    } else {
        echo "Suurim number on: {$kasutaja3}";
    }
}