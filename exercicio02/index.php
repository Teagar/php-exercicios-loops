<?php
/**
 * =============================================
 * EXERCÍCIO 02 - Controle de Gastos da Semana
 * =============================================
 * 
 * CONTEXTO:
 * Você quer anotar seus gastos de cada dia da semana para controlar
 * suas finanças e saber em qual dia gastou mais!
 * 
 * INSTRUÇÕES:
 * 1. Exiba: "=== CONTROLE DE GASTOS SEMANAL ==="
 * 2. Use um LOOP que rode 7 vezes (uma para cada dia da semana)
 * 3. Dentro do loop, use SWITCH para determinar o nome do dia:
 *    - 1 = Segunda, 2 = Terça, ..., 7 = Domingo
 * 4. Para cada dia, peça o valor gasto usando readline():
 *    "Quanto gastou na [DIA]? R$ "
 * 5. Use IF/ELSEIF/ELSE para classificar o gasto do dia:
 *    - R$ 0: "Parabéns! Você não gastou nada!"
 *    - R$ 1 a 50: "Gasto baixo."
 *    - R$ 51 a 150: "Gasto moderado."
 *    - Acima de R$ 150: "Gasto alto! Cuidado!"
 * 6. Vá ACUMULANDO o total gasto na semana (operação aritmética)
 * 7. Ao final do loop, exiba com concatenação:
 *    "=== RESUMO DA SEMANA ==="
 *    "Total gasto: R$ [TOTAL]"
 *    "Média diária: R$ [TOTAL / 7]"
 * 8. Use IF/ELSEIF/ELSE para o resumo final:
 *    - Total até R$ 200: "Semana econômica! Ótimo controle!"
 *    - Total de R$ 201 a R$ 500: "Semana normal. Pode melhorar!"
 *    - Total acima de R$ 500: "Semana cara! Hora de economizar!"
 * 
 * RESOLVA ESTE EXERCÍCIO 3 VEZES: for.php, while.php, dowhile.php
 * 
 * EXEMPLO DE SAÍDA:
 * ---
 * === CONTROLE DE GASTOS SEMANAL ===
 * 
 * Quanto gastou na Segunda? R$ 45
 * Gasto baixo.
 * Quanto gastou na Terça? R$ 0
 * Parabéns! Você não gastou nada!
 * Quanto gastou na Quarta? R$ 80
 * Gasto moderado.
 * Quanto gastou na Quinta? R$ 200
 * Gasto alto! Cuidado!
 * Quanto gastou na Sexta? R$ 55
 * Gasto moderado.
 * Quanto gastou no Sábado? R$ 300
 * Gasto alto! Cuidado!
 * Quanto gastou no Domingo? R$ 120
 * Gasto moderado.
 * 
 * === RESUMO DA SEMANA ===
 * Total gasto: R$ 800.00
 * Média diária: R$ 114.29
 * Semana cara! Hora de economizar!
 * ---
 */

// Escreva seu código aqui (versão FOR / WHILE / DO WHILE):
