<?php

$n = $_GET['n'];

echo "{$n} + {$n}{$n} + {$n}{$n}{$n} = " . ($n + ($n . $n) + ($n . $n . $n));