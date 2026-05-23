<?php

echo "=== CONTROLE DE GASTOS SEMANAL ===" . "\n\n";

$totalGasto = 0;
$i = 1;

do {
    $nomeDia = "";

    switch ($i) {
        case 1:
            $nomeDia = "Segunda";
            break;
        case 2:
            $nomeDia = "Terça";
            break;
        case 3:
            $nomeDia = "Quarta";
            break;
        case 4:
            $nomeDia = "Quinta";
            break;
        case 5:
            $nomeDia = "Sexta";
            break;
        case 6:
            $nomeDia = "Sábado";
            break;
        case 7:
            $nomeDia = "Domingo";
            break;
    }

    $gasto = (float) readline("Quanto gastou na " . $nomeDia . "? R$ ");

    if ($gasto == 0) {
        echo "Parabéns! Você não gastou nada!" . "\n\n";
    } elseif ($gasto >= 1 && $gasto <= 50) {
        echo "Gasto baixo." . "\n\n";
    } elseif ($gasto >= 51 && $gasto <= 150) {
        echo "Gasto moderado." . "\n\n";
    } else {
        echo "Gasto alto! Cuidado!" . "\n\n";
    }

    $totalGasto = $totalGasto + $gasto;
    $i++;
} while ($i <= 7);

$media = $totalGasto / 7;

echo "=== RESUMO DA SEMANA ===" . "\n";
echo "Total gasto: R$ " . number_format($totalGasto, 2, '.', '') . "\n";
echo "Média diária: R$ " . number_format($media, 2, '.', '') . "\n";

if ($totalGasto <= 200) {
    echo "Semana econômica! Ótimo controle!" . "\n";
} elseif ($totalGasto >= 201 && $totalGasto <= 500) {
    echo "Semana normal. Pode melhorar!" . "\n";
} else {
    echo "Semana cara! Hora de economizar!" . "\n";
}
