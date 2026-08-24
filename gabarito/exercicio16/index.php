<?php
/** EXERCÍCIO 16 - Conte quantas notas são aprovadas (>= 7), recuperação (>= 5) e reprovadas. */
$notas = [8, 4.5, 7, 6, 3, 9.5];
$aprovadas = $recuperacao = $reprovadas = 0;
foreach ($notas as $nota) {
    if ($nota >= 7) $aprovadas++;
    elseif ($nota >= 5) $recuperacao++;
    else $reprovadas++;
}
echo "Aprovadas: $aprovadas | Recuperação: $recuperacao | Reprovadas: $reprovadas" . PHP_EOL;
