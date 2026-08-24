<?php
/** EXERCÍCIO 08 - Exiba somente os números pares entre 1 e 20 usando for. */
for ($numero = 1; $numero <= 20; $numero++) {
    if ($numero % 2 === 0) echo $numero . PHP_EOL;
}
