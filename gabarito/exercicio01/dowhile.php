<?php

echo "=== SIMULADOR DE PARCELAS ===" . "\n\n";

$produto = readline("Nome do produto: ");
$valor = (float) readline("Valor total (R$): ");
$parcelas = (int) readline("Número de parcelas (1-12): ");

$erro = false;

if ($valor <= 0) {
    echo "\n" . "Erro: Valor inválido!" . "\n";
    $erro = true;
} else {
    if ($parcelas < 1 || $parcelas > 12) {
        echo "\n" . "Erro: Parcelas entre 1 e 12!" . "\n";
        $erro = true;
    }
}

if (!$erro) {
    $juros = 0;

    switch (true) {
        case ($parcelas >= 1 && $parcelas <= 3):
            $juros = 0;
            break;
        case ($parcelas >= 4 && $parcelas <= 6):
            $juros = 5;
            break;
        case ($parcelas >= 7 && $parcelas <= 9):
            $juros = 10;
            break;
        case ($parcelas >= 10 && $parcelas <= 12):
            $juros = 15;
            break;
    }

    $valorFinal = $valor + ($valor * $juros / 100);
    $valorParcela = $valorFinal / $parcelas;

    echo "\n" . "Juros aplicados: " . $juros . "%" . "\n";
    echo "Valor final: R$ " . number_format($valorFinal, 2, '.', '') . "\n\n";
    echo "--- PARCELAS ---" . "\n";

    $i = 1;
    do {
        echo "Parcela " . $i . "/" . $parcelas . ": R$ " . number_format($valorParcela, 2, '.', '') . "\n";
        $i++;
    } while ($i <= $parcelas);

    echo "----------------" . "\n\n";
    echo "Produto: " . $produto . "\n";
    echo "Valor original: R$ " . number_format($valor, 2, '.', '') . "\n";
    echo "Juros: " . $juros . "%" . "\n";
    echo "Valor final: R$ " . number_format($valorFinal, 2, '.', '') . "\n";
}
