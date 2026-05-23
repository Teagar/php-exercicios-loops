<?php

echo "=== MONTAR PLAYLIST ===" . "\n\n";

$nomePlaylist = readline("Nome da playlist: ");
$qtdMusicas = (int) readline("Quantas músicas (1-10)? ");

if ($qtdMusicas < 1 || $qtdMusicas > 10) {
    echo "\n" . "Erro: Entre 1 e 10 músicas!" . "\n";
} else {
    $tempoTotal = 0;
    $i = 1;

    echo "\n";

    do {
        $nomeMusica = readline("Música " . $i . "/" . $qtdMusicas . " - Nome: ");
        $duracao = (float) readline("Duração em minutos: ");

        echo "Gênero: [1]Pop [2]Rock [3]Sertanejo [4]Rap [5]Outro" . "\n";
        $generoOpcao = readline("Opção: ");

        $genero = "";
        switch ($generoOpcao) {
            case "1":
                $genero = "Pop";
                break;
            case "2":
                $genero = "Rock";
                break;
            case "3":
                $genero = "Sertanejo";
                break;
            case "4":
                $genero = "Rap";
                break;
            case "5":
                $genero = "Outro";
                break;
            default:
                $genero = "Indefinido";
                break;
        }

        $classificacao = "";
        if ($duracao <= 2) {
            $classificacao = "Música curta";
        } elseif ($duracao <= 4) {
            $classificacao = "Duração padrão";
        } else {
            $classificacao = "Música longa";
        }

        $tempoTotal = $tempoTotal + $duracao;

        echo $i . ". " . $nomeMusica . " (" . $genero . ") - " . $duracao . " min - " . $classificacao . "\n\n";

        $i++;
    } while ($i <= $qtdMusicas);

    echo "=== PLAYLIST: " . $nomePlaylist . " ===" . "\n";
    echo "Total de músicas: " . $qtdMusicas . "\n";
    echo "Tempo total: " . $tempoTotal . " minutos" . "\n\n";

    $trajeto = (float) readline("Qual o tempo do seu trajeto (minutos)? ");

    $diferenca = $tempoTotal - $trajeto;

    if ($tempoTotal < $trajeto) {
        echo "Sobram " . ($trajeto - $tempoTotal) . " minutos. Adicione mais músicas!" . "\n";
    } elseif ($tempoTotal == $trajeto) {
        echo "Perfeito! A playlist cabe exatamente no trajeto!" . "\n";
    } else {
        echo "A playlist é " . $diferenca . " minutos maior que o trajeto." . "\n";
    }
}
