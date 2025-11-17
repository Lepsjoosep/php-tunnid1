<?php

$kasutaja1 = $_GET['kasutaja1'];

echo "Kasutaja 1: $kasutaja1 <br>";

if (($kasutaja1 % 400 == 0) || ($kasutaja1 % 100 != 0 && $kasutaja1 % 4 == 0)) {
    echo "Sisestatud aasta on liigaasta.";
} else {
    echo "Sisestatud aasta ei ole liigaasta.";
}