<?php
/** EXERCÍCIO 12 - Exiba produto e preço percorrendo o array associativo com foreach. */
$precos = ['Caderno' => 18.50, 'Caneta' => 3.00, 'Mochila' => 120.00];
foreach ($precos as $produto => $preco) {
    echo $produto . ': R$ ' . number_format($preco, 2, ',', '.') . PHP_EOL;
}
