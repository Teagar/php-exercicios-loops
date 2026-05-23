<?php

echo "=== FICHA DE TREINO ===" . "\n\n";

$aluno = readline("Nome do aluno: ");

echo "\n" . "Escolha o treino:" . "\n";
echo "[1] Treino A - Peito (4 séries)" . "\n";
echo "[2] Treino B - Costas (3 séries)" . "\n";
echo "[3] Treino C - Pernas (5 séries)" . "\n";

$opcao = readline("Opção: ");

$nomeTreino = "";
$series = 0;
$ex1 = "";
$ex2 = "";
$ex3 = "";
$valido = true;

switch ($opcao) {
    case "1":
        $nomeTreino = "A - Peito";
        $series = 4;
        $ex1 = "Supino Reto";
        $ex2 = "Crucifixo";
        $ex3 = "Flexão";
        break;
    case "2":
        $nomeTreino = "B - Costas";
        $series = 3;
        $ex1 = "Puxada Frontal";
        $ex2 = "Remada Curvada";
        $ex3 = "Pulldown";
        break;
    case "3":
        $nomeTreino = "C - Pernas";
        $series = 5;
        $ex1 = "Agachamento";
        $ex2 = "Leg Press";
        $ex3 = "Cadeira Extensora";
        break;
    default:
        $valido = false;
        echo "\n" . "Treino inválido!" . "\n";
        break;
}

if ($valido) {
    $peso = (float) readline("\nPeso utilizado (kg): ");

    if ($peso <= 20) {
        echo "Carga leve - foco em técnica" . "\n";
    } elseif ($peso <= 50) {
        echo "Carga moderada - bom trabalho" . "\n";
    } else {
        echo "Carga pesada - cuidado com a postura!" . "\n";
    }

    echo "\n" . "--- TREINO " . $nomeTreino . " ---" . "\n\n";

    // Exercício 1
    $i = 1;
    do {
        echo $ex1 . " - Série " . $i . "/" . $series . " - " . $peso . "kg" . "\n";
        $i++;
    } while ($i <= $series);

    echo "\n";

    // Exercício 2
    $i = 1;
    do {
        echo $ex2 . " - Série " . $i . "/" . $series . " - " . $peso . "kg" . "\n";
        $i++;
    } while ($i <= $series);

    echo "\n";

    // Exercício 3
    $i = 1;
    do {
        echo $ex3 . " - Série " . $i . "/" . $series . " - " . $peso . "kg" . "\n";
        $i++;
    } while ($i <= $series);

    $volume = 3 * $series * $peso * 12;

    echo "\n" . "--- RESUMO ---" . "\n";
    echo "Aluno: " . $aluno . "\n";
    echo "Treino: " . $nomeTreino . "\n";
    echo "Volume total: " . $volume . "kg (3 exercícios x " . $series . " séries x " . $peso . "kg x 12 reps)" . "\n";
}
