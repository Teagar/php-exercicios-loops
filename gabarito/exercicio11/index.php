<?php
/** EXERCÍCIO 11 - Calcule total e média das notas com foreach. */
$notas = [7.5, 8.0, 6.5, 9.0];
$total = 0;
$quantidade = 0;
foreach ($notas as $nota) {
    $total += $nota;
    $quantidade++;
}
echo "Total: $total | Média: " . ($total / $quantidade) . PHP_EOL;
