<?php
/** EXERCÍCIO 20 - Exiba coordenadas (linha, coluna) de uma grade 3x3, exceto quando linha e coluna forem iguais. */
for ($linha = 1; $linha <= 3; $linha++) {
    for ($coluna = 1; $coluna <= 3; $coluna++) {
        if ($linha === $coluna) continue;
        echo "($linha, $coluna)" . PHP_EOL;
    }
}
