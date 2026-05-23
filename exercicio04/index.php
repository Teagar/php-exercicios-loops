<?php
/**
 * =============================================
 * EXERCÍCIO 04 - Treino na Academia (Séries e Repetições)
 * =============================================
 * 
 * CONTEXTO:
 * Você é personal trainer e precisa montar a ficha de treino
 * para seu aluno, mostrando cada série de cada exercício!
 * 
 * INSTRUÇÕES:
 * 1. Peça o NOME DO ALUNO usando readline()
 * 2. Exiba o menu de treinos com SWITCH:
 *    [1] Treino A - Peito (3 exercícios, 4 séries cada)
 *    [2] Treino B - Costas (3 exercícios, 3 séries cada)
 *    [3] Treino C - Pernas (3 exercícios, 5 séries cada)
 * 3. Peça a opção usando readline()
 * 4. Use SWITCH para definir:
 *    - O nome do treino
 *    - O número de séries
 *    - Os nomes dos 3 exercícios (use variáveis: $ex1, $ex2, $ex3)
 *      Exemplos:
 *      Treino A: "Supino Reto", "Crucifixo", "Flexão"
 *      Treino B: "Puxada Frontal", "Remada Curvada", "Pulldown"
 *      Treino C: "Agachamento", "Leg Press", "Cadeira Extensora"
 * 5. Peça o PESO (kg) que o aluno vai usar usando readline()
 * 6. Use IF/ELSEIF/ELSE para classificar o peso:
 *    - Até 20kg: "Carga leve - foco em técnica"
 *    - 21 a 50kg: "Carga moderada - bom trabalho"
 *    - Acima de 50kg: "Carga pesada - cuidado com a postura!"
 * 7. Use um LOOP para exibir cada série de cada exercício:
 *    (O loop vai rodar [número de séries] vezes para CADA exercício)
 *    Formato:
 *    "[EXERCÍCIO] - Série [N]/[TOTAL] - [PESO]kg"
 * 8. No final, calcule o VOLUME TOTAL:
 *    volume = 3 exercícios * séries * peso * 12 repetições (fixo)
 *    Exiba: "Volume total do treino: [VOLUME]kg"
 * 
 * RESOLVA ESTE EXERCÍCIO 3 VEZES: for.php, while.php, dowhile.php
 * 
 * EXEMPLO DE SAÍDA:
 * ---
 * === FICHA DE TREINO ===
 * 
 * Nome do aluno: João
 * 
 * Escolha o treino:
 * [1] Treino A - Peito (4 séries)
 * [2] Treino B - Costas (3 séries)
 * [3] Treino C - Pernas (5 séries)
 * Opção: 1
 * 
 * Peso utilizado (kg): 30
 * Carga moderada - bom trabalho
 * 
 * --- TREINO A - PEITO ---
 * 
 * Supino Reto - Série 1/4 - 30kg
 * Supino Reto - Série 2/4 - 30kg
 * Supino Reto - Série 3/4 - 30kg
 * Supino Reto - Série 4/4 - 30kg
 * 
 * Crucifixo - Série 1/4 - 30kg
 * Crucifixo - Série 2/4 - 30kg
 * Crucifixo - Série 3/4 - 30kg
 * Crucifixo - Série 4/4 - 30kg
 * 
 * Flexão - Série 1/4 - 30kg
 * Flexão - Série 2/4 - 30kg
 * Flexão - Série 3/4 - 30kg
 * Flexão - Série 4/4 - 30kg
 * 
 * --- RESUMO ---
 * Aluno: João
 * Treino: A - Peito
 * Volume total: 4320kg (3 exercícios x 4 séries x 30kg x 12 reps)
 * ---
 */

// Escreva seu código aqui (versão FOR / WHILE / DO WHILE):
