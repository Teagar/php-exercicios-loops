<?php
/** EXERCÍCIO 13 - Encontre o primeiro número negativo e interrompa o loop com break. */
$numeros = [8, 3, 0, -4, -9, 10];
foreach ($numeros as $numero) {
    if ($numero < 0) {
        echo "Primeiro negativo: $numero" . PHP_EOL;
        break;
    }
}
