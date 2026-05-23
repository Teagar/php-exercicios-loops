<?php
/**
 * =============================================
 * EXERCÍCIO 01 - Contador de Parcelas (Compra Parcelada)
 * =============================================
 * 
 * CONTEXTO:
 * Você está comprando um celular novo e quer ver como ficam as parcelas!
 * 
 * INSTRUÇÕES:
 * 1. Peça o NOME DO PRODUTO usando readline()
 * 2. Peça o VALOR TOTAL do produto usando readline()
 * 3. Peça o NÚMERO DE PARCELAS usando readline()
 * 4. Use IF/ELSE para validar:
 *    - Se o valor for menor ou igual a 0: "Erro: Valor inválido!"
 *    - Se parcelas for menor que 1 ou maior que 12: "Erro: Parcelas entre 1 e 12!"
 *    - Senão: prossiga
 * 5. Use SWITCH para aplicar juros conforme número de parcelas:
 *    - 1 a 3 parcelas: sem juros (0%)
 *    - 4 a 6 parcelas: 5% de juros
 *    - 7 a 9 parcelas: 10% de juros
 *    - 10 a 12 parcelas: 15% de juros
 *    (Dica: use switch(true) com condições nos cases)
 * 6. Calcule o valor total com juros e o valor de cada parcela
 * 7. Use um LOOP para exibir cada parcela:
 *    "Parcela 1/X: R$ [VALOR]"
 *    "Parcela 2/X: R$ [VALOR]"
 *    ...
 * 8. No final exiba o resumo com concatenação:
 *    "Produto: [NOME]"
 *    "Valor original: R$ [VALOR]"
 *    "Juros: [X]%"
 *    "Valor final: R$ [VALOR_COM_JUROS]"
 * 
 *  RESOLVA ESTE EXERCÍCIO 3 VEZES:
 *    - for.php -> usando FOR
 *    - while.php -> usando WHILE
 *    - dowhile.php -> usando DO WHILE
 * 
 * EXEMPLO DE SAÍDA:
 * ---
 * === SIMULADOR DE PARCELAS ===
 * 
 * Nome do produto: iPhone 15
 * Valor total (R$): 5000
 * Número de parcelas (1-12): 5
 * 
 * Juros aplicados: 5%
 * Valor final: R$ 5250.00
 * 
 * --- PARCELAS ---
 * Parcela 1/5: R$ 1050.00
 * Parcela 2/5: R$ 1050.00
 * Parcela 3/5: R$ 1050.00
 * Parcela 4/5: R$ 1050.00
 * Parcela 5/5: R$ 1050.00
 * ----------------
 * 
 * Produto: iPhone 15
 * Valor original: R$ 5000.00
 * Juros: 5%
 * Valor final: R$ 5250.00
 * ---
 */

// Escreva seu código aqui (versão FOR / WHILE / DO WHILE):
