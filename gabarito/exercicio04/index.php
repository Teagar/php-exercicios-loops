<?php
/** EXERCÍCIO 04 - Use do-while para exibir ao menos uma senha de atendimento, mesmo com apenas um cliente. */
$quantidadeClientes = 3;
$senha = 1;
do {
    echo "Atendimento $senha" . PHP_EOL;
    $senha++;
} while ($senha <= $quantidadeClientes);
