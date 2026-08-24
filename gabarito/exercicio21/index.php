<?php
/** EXERCÍCIO 21 - Cinema: mapa e relatório. */
$mapa = [
    ['O', 'O', 'X', 'O', 'O'],
    ['O', 'L', 'L', 'O', 'X'],
    ['O', 'O', 'O', 'O', 'O'],
    ['L', 'L', 'X', 'L', 'O'],
];
$livres = $ocupados = $bloqueados = 0;
$primeiraLotada = null;
foreach ($mapa as $indiceLinha => $fileira) {
    $temLivre = false;
    echo 'Fileira ' . ($indiceLinha + 1) . ': ';
    foreach ($fileira as $indiceColuna => $estado) {
        echo ($indiceColuna + 1) . "=$estado ";
        if ($estado === 'X') {
            $bloqueados++;
            continue;
        }
        if ($estado === 'L') {
            $livres++;
            $temLivre = true;
        } else {
            $ocupados++;
        }
    }
    echo PHP_EOL;
    if (!$temLivre && $primeiraLotada === null) {
        $primeiraLotada = $indiceLinha + 1;
        break;
    }
}
echo "Livres: $livres | Ocupados: $ocupados | Bloqueados: $bloqueados" . PHP_EOL;
echo 'Arrecadação: R$ ' . number_format($ocupados * 25, 2, ',', '.') . PHP_EOL;
echo 'Primeira fileira lotada: ' . ($primeiraLotada ?? 'nenhuma') . PHP_EOL;
