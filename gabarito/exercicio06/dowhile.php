<?php

echo "=== ADIVINHE O NÚMERO ===" . "\n\n";

$jogador = readline("Nome do jogador: ");

echo "\n" . "Escolha a dificuldade:" . "\n";
echo "[1] Fácil (1-10, 5 tentativas)" . "\n";
echo "[2] Médio (1-50, 7 tentativas)" . "\n";
echo "[3] Difícil (1-100, 10 tentativas)" . "\n";

$dificuldade = readline("Opção: ");

$limite = 0;
$maxTentativas = 0;
$pontosPorAcerto = 0;
$nivel = "";
$valido = true;

switch ($dificuldade) {
    case "1":
        $limite = 10;
        $maxTentativas = 5;
        $pontosPorAcerto = 10;
        $nivel = "Fácil";
        break;
    case "2":
        $limite = 50;
        $maxTentativas = 7;
        $pontosPorAcerto = 20;
        $nivel = "Médio";
        break;
    case "3":
        $limite = 100;
        $maxTentativas = 10;
        $pontosPorAcerto = 50;
        $nivel = "Difícil";
        break;
    default:
        $valido = false;
        echo "\n" . "Dificuldade inválida!" . "\n";
        break;
}

if ($valido) {
    $numeroSecreto = rand(1, $limite);
    $pontuacao = 100;
    $acertou = false;
    $i = 1;

    echo "\n" . "Pensei em um número de 1 a " . $limite . ". Tente adivinhar!" . "\n\n";

    do {
        echo "Tentativa " . $i . "/" . $maxTentativas . " | Pontuação: " . $pontuacao . "\n";
        $palpite = (int) readline("Seu palpite (1-" . $limite . "): ");

        if ($palpite == $numeroSecreto) {
            $pontuacao = $pontuacao + $pontosPorAcerto;
            echo "Parabéns, " . $jogador . "! O número era " . $numeroSecreto . "!" . "\n\n";
            $acertou = true;
            break;
        } elseif ($palpite < $numeroSecreto) {
            echo "⬆️ Tente um número MAIOR!" . "\n\n";
            $pontuacao = $pontuacao - 10;
        } else {
            echo "Tente um número MENOR!" . "\n\n";
            $pontuacao = $pontuacao - 10;
        }

        if ($pontuacao < 0) {
            $pontuacao = 0;
        }

        $i++;
    } while ($i <= $maxTentativas);

    if (!$acertou) {
        echo "Game Over! O número era " . $numeroSecreto . "." . "\n\n";
    }

    echo "=== RESULTADO ===" . "\n";
    echo "Jogador: " . $jogador . "\n";
    echo "Dificuldade: " . $nivel . "\n";
    echo "Pontuação final: " . $pontuacao . " pontos" . "\n";

    switch (true) {
        case ($pontuacao >= 100):
            echo "Ranking: MESTRE!" . "\n";
            break;
        case ($pontuacao >= 70):
            echo "Ranking: BOM!" . "\n";
            break;
        case ($pontuacao >= 40):
            echo "Ranking: REGULAR" . "\n";
            break;
        default:
            echo "Ranking: PRECISA TREINAR!" . "\n";
            break;
    }
}
