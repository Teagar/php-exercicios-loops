<?php
/**
 * EXERCÍCIO 21 - Cinema: mapa e relatório.
 * Cada posição vale L (livre), O (ocupada) ou X (bloqueada). Percorra o mapa
 * com loops aninhados, numere fileiras e assentos, ignore X com continue,
 * conte cada estado e some R$ 25 por assento O. Ao encontrar a primeira
 * fileira totalmente sem assentos livres, registre seu número e use break
 * somente após terminar a análise dessa fileira. Exiba mapa, contagens,
 * arrecadação e a primeira fileira lotada (ou "nenhuma").
 */
$mapa = [
    ['O', 'O', 'X', 'O', 'O'],
    ['O', 'L', 'L', 'O', 'X'],
    ['O', 'O', 'O', 'O', 'O'],
    ['L', 'L', 'X', 'L', 'O'],
];
// TODO: combine loops aninhados, contadores, acumulador, continue e break.
