<?php
/** EXERCÍCIO 05 - Use do-while para percorrer as tentativas até encontrar a primeira nota entre 0 e 10. */
$tentativas = [12, -2, 8.5];
$indice = 0;
do {
    $nota = $tentativas[$indice];
    echo "Tentativa: $nota" . PHP_EOL;
    $indice++;
} while (($nota < 0 || $nota > 10) && $indice < count($tentativas));
echo "Nota válida: $nota" . PHP_EOL;
