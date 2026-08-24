<?php
/** EXERCÍCIO 15 - Some despesas na ordem e pare antes de ultrapassar o orçamento. */
$orcamento = 100.00;
$despesas = [25.00, 30.00, 50.00, 10.00];
$total = 0;
$quantidade = 0;
foreach ($despesas as $despesa) {
    if ($total + $despesa > $orcamento) break;
    $total += $despesa;
    $quantidade++;
}
echo "Despesas: $quantidade | Total: R$ " . number_format($total, 2, ',', '.') . PHP_EOL;
