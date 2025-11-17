<?php   


$raadius = $_GET['raadius'];

$pindala = 3.14 * $raadius * $raadius;

$ümbermõõt = 2 *  3.14 * $raadius;

echo "Raadius: {$raadius} <br>Pindala: {$pindala} <br>Ümbermõõt: {$ümbermõõt}";
