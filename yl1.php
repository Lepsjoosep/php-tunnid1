<?php


$eek = $_GET['eek'];

$eur = $eek / 15.6466;

$eur = round($eur, 2);

echo "Kroonid: {$eek} <br>Eurod: {$eur}";