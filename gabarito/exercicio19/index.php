<?php
/** EXERCÍCIO 19 - Exiba as tabuadas de 1 a 5, cada uma de 1 a 10, com loops aninhados. */
for ($tabuada = 1; $tabuada <= 5; $tabuada++) {
    for ($i = 1; $i <= 10; $i++) echo "$tabuada x $i = " . ($tabuada * $i) . PHP_EOL;
    echo PHP_EOL;
}
