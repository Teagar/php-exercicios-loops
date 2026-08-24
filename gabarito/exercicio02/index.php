<?php
/** EXERCÍCIO 02 - Faça uma contagem regressiva de 10 até 0 com while e escreva "Já!" ao final. */
$numero = 10;
while ($numero >= 0) {
    echo $numero . PHP_EOL;
    $numero--;
}
echo 'Já!' . PHP_EOL;
