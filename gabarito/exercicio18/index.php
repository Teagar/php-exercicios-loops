<?php
/** EXERCÍCIO 18 - Desenhe um retângulo de 4 linhas por 6 colunas com loops for aninhados. */
$linhas = 4;
$colunas = 6;
for ($linha = 1; $linha <= $linhas; $linha++) {
    for ($coluna = 1; $coluna <= $colunas; $coluna++) echo '*';
    echo PHP_EOL;
}
