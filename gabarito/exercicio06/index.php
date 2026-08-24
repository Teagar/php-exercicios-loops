<?php
/** EXERCÍCIO 06 - Simule um menu com do-while e encerre quando a opção for 0. */
$opcoes = [1, 2, 0];
$indice = 0;
do {
    $opcao = $opcoes[$indice++];
    switch ($opcao) {
        case 1: echo 'Consultar' . PHP_EOL; break;
        case 2: echo 'Cadastrar' . PHP_EOL; break;
        case 0: echo 'Sair' . PHP_EOL; break;
    }
} while ($opcao !== 0 && $indice < count($opcoes));
