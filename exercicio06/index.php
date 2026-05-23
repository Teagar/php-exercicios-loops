<?php
/**
 * =============================================
 * EXERCÍCIO 06 - Jogo: Adivinhe o Número (com Pontuação)
 * =============================================
 * 
 * CONTEXTO:
 * Um jogo clássico! O computador "pensa" em um número e você
 * tem que adivinhar. A cada rodada você ganha ou perde pontos!
 * 
 * INSTRUÇÕES:
 * 1. Peça o NOME DO JOGADOR usando readline()
 * 2. Exiba menu de DIFICULDADE com switch:
 *    [1] Fácil - número de 1 a 10, 5 tentativas, +10 pontos por acerto
 *    [2] Médio - número de 1 a 50, 7 tentativas, +20 pontos por acerto
 *    [3] Difícil - número de 1 a 100, 10 tentativas, +50 pontos por acerto
 * 3. Peça a dificuldade usando readline()
 * 4. Use SWITCH para definir: $limite, $maxTentativas, $pontosPorAcerto
 *    - default: "Dificuldade inválida!"
 * 5. Gere o número secreto: $numeroSecreto = rand(1, $limite);
 * 6. Defina $pontuacao = 100 (começa com 100 e perde a cada erro)
 * 7. Use um LOOP com máximo de tentativas:
 *    a. Exiba: "Tentativa [N]/[MAX] | Pontuação: [PONTOS]"
 *    b. Peça o palpite usando readline(): "Seu palpite (1-[LIMITE]): "
 *    c. Use IF/ELSEIF/ELSE para verificar:
 *       - Se acertou:
 *         "Parabéns, [NOME]! O número era [NUMERO]!"
 *         $pontuacao = $pontuacao + $pontosPorAcerto
 *         → break
 *       - Se o palpite é MENOR que o número:
 *         "Tente um número MAIOR!"
 *         $pontuacao = $pontuacao - 10
 *       - Se o palpite é MAIOR que o número:
 *         "Tente um número MENOR!"
 *         $pontuacao = $pontuacao - 10
 *    d. Use IF/ELSE para verificar pontuação:
 *       - Se pontuação ficar abaixo de 0: mantenha em 0
 * 8. Se esgotou as tentativas sem acertar:
 *    "Game Over! O número era [NUMERO]."
 * 9. Exiba o resultado final com concatenação:
 *    "=== RESULTADO ==="
 *    "Jogador: [NOME]"
 *    "Dificuldade: [NIVEL]"
 *    "Pontuação final: [PONTOS] pontos"
 * 10. Use SWITCH para dar uma classificação pela pontuação:
 *    - 100 ou mais: "Ranking: MESTRE!"
 *    - 70 a 99: "Ranking: BOM!"
 *    - 40 a 69: "Ranking: REGULAR"
 *    - Abaixo de 40: "Ranking: PRECISA TREINAR!"
 *    (use switch(true) com condições)
 * 
 * RESOLVA ESTE EXERCÍCIO 3 VEZES: for.php, while.php, dowhile.php
 * 
 * EXEMPLO DE SAÍDA:
 * ---
 * === ADIVINHE O NÚMERO ===
 * 
 * Nome do jogador: Lucas
 * 
 * Escolha a dificuldade:
 * [1] Fácil (1-10, 5 tentativas)
 * [2] Médio (1-50, 7 tentativas)
 * [3] Difícil (1-100, 10 tentativas)
 * Opção: 1
 * 
 * Pensei em um número de 1 a 10. Tente adivinhar!
 * 
 * Tentativa 1/5 | Pontuação: 100
 * Seu palpite (1-10): 5
 * Tente um número MAIOR!
 * 
 * Tentativa 2/5 | Pontuação: 90
 * Seu palpite (1-10): 8
 * Tente um número MENOR!
 * 
 * Tentativa 3/5 | Pontuação: 80
 * Seu palpite (1-10): 7
 * Parabéns, Lucas! O número era 7!
 * 
 * === RESULTADO ===
 * Jogador: Lucas
 * Dificuldade: Fácil
 * Pontuação final: 90 pontos
 * Ranking: BOM!
 * ---
 */

// Escreva seu código aqui (versão FOR / WHILE / DO WHILE):
