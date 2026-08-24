<?php
/** EXERCÍCIO 14 - Exiba de 1 a 20, ignorando múltiplos de 3 com continue. */
for ($numero = 1; $numero <= 20; $numero++) {
    if ($numero % 3 === 0) continue;
    echo $numero . PHP_EOL;
}
