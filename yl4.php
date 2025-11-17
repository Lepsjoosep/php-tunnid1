<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width='device-width', initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="./yl4.php" method="post">
    Kasutaja 1: <input type="number" name="kasutaja1"><br>
    Kasutaja 2: <input type="number" name="kasutaja2"><br>  
<input type="submit" value="Saada andmed"><br>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kasutaja1']) && isset($_POST['kasutaja2'])) {
    $kasutaja1 = $_POST['kasutaja1'];
    $kasutaja2 = $_POST['kasutaja2'];

    echo "Kasutaja 1: {$kasutaja1} <br>Kasutaja 2: {$kasutaja2} <br>";

if ($kasutaja1 > $kasutaja2) {
    echo "Suurem number on: {$kasutaja1}";
} elseif ($kasutaja2 > $kasutaja1) {
    echo "Suurem number on: {$kasutaja2}";
} else {
    echo "Mõlemad numbrid on võrdsed: {$kasutaja1}";
}
}
?>
</body>
</html>