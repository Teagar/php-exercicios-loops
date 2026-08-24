<?php
/** EXERCÍCIO 03 - Some os inteiros de 1 até $limite usando while e exiba o total. */
$limite = 100;
$contador = 1;
$total = 0;
while ($contador <= $limite) {
    $total += $contador;
    $contador++;
}
echo "Total: $total" . PHP_EOL;
