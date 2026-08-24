<?php
/** EXERCÍCIO 09 - Calcule 6! usando for e um acumulador. */
$numero = 6;
$fatorial = 1;
for ($i = 1; $i <= $numero; $i++) $fatorial *= $i;
echo "$numero! = $fatorial" . PHP_EOL;
