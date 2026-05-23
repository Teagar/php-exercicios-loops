<?php

echo "=== CONECTAR AO WI-FI ===" . "\n\n";

$senhaCorreta = "php123";
$maxTentativas = 5;
$acertou = false;
$i = 1;

do {
    echo "Tentativa " . $i . "/" . $maxTentativas . "\n";
    $tentativa = readline("Digite a senha do Wi-Fi: ");

    if ($tentativa == $senhaCorreta) {
        echo "Senha correta! Conectado ao Wi-Fi!" . "\n\n";
        $acertou = true;
        break;
    } else {
        echo "Senha incorreta!" . "\n";

        if ($i <= 2) {
            echo "Dica: A senha tem 6 caracteres." . "\n\n";
        } elseif ($i <= 4) {
            echo "Dica: A senha começa com 'php'." . "\n\n";
        } else {
            echo "Última chance!" . "\n\n";
        }
    }

    $i++;
} while ($i <= $maxTentativas);

if (!$acertou) {
    echo "Bloqueado! Você errou 5 vezes. Peça a senha para o dono." . "\n\n";
}

echo "Tentativas utilizadas: " . $i . "/" . $maxTentativas . "\n";
