<?php
/**
 * =============================================
 * EXERCÍCIO 03 - Senha do Wi-Fi (Tentativas Limitadas)
 * =============================================
 * 
 * CONTEXTO:
 * Você chegou na casa de um amigo e precisa adivinhar a senha do Wi-Fi!
 * Você tem no máximo 5 tentativas antes de ser bloqueado.
 * 
 * INSTRUÇÕES:
 * 1. Defina a senha correta no código: $senhaCorreta = "php123"
 * 2. Defina o máximo de tentativas: $maxTentativas = 5
 * 3. Use um LOOP que permita no máximo 5 tentativas
 * 4. Em cada tentativa:
 *    a. Exiba com concatenação: "Tentativa [N]/5"
 *    b. Peça a senha usando readline(): "Digite a senha do Wi-Fi: "
 *    c. Use IF/ELSE para verificar:
 *       - Se acertou: "Senha correta! Conectado ao Wi-Fi!"
 *         → Pare o loop (break)
 *       - Se errou: "Senha incorreta!"
 *    d. Use IF/ELSEIF/ELSE para dar dicas conforme a tentativa:
 *       - Tentativa 1 ou 2: "Dica: A senha tem 6 caracteres."
 *       - Tentativa 3 ou 4: "Dica: A senha começa com 'php'."
 *       - Tentativa 5: "Última chance!"
 * 5. Se esgotou as 5 tentativas sem acertar:
 *    "Bloqueado! Você errou 5 vezes. Peça a senha para o dono."
 * 6. Exiba quantas tentativas foram usadas:
 *    "Tentativas utilizadas: [N]/5"
 * 
 * RESOLVA ESTE EXERCÍCIO 3 VEZES: for.php, while.php, dowhile.php
 * 
 * EXEMPLO DE SAÍDA (acertando na 3ª tentativa):
 * ---
 * === CONECTAR AO WI-FI ===
 * 
 * Tentativa 1/5
 * Digite a senha do Wi-Fi: abc123
 * Senha incorreta!
 * Dica: A senha tem 6 caracteres.
 * 
 * Tentativa 2/5
 * Digite a senha do Wi-Fi: wifi12
 * Senha incorreta!
 * Dica: A senha tem 6 caracteres.
 * 
 * Tentativa 3/5
 * Digite a senha do Wi-Fi: php123
 * Senha correta! Conectado ao Wi-Fi!
 * 
 * Tentativas utilizadas: 3/5
 * ---
 * 
 * EXEMPLO DE SAÍDA (errando tudo):
 * ---
 * ...
 * Tentativa 5/5
 * Digite a senha do Wi-Fi: php999
 * Senha incorreta!
 * Última chance!
 * 
 * Bloqueado! Você errou 5 vezes. Peça a senha para o dono.
 * Tentativas utilizadas: 5/5
 * ---
 */

// Escreva seu código aqui (versão FOR / WHILE / DO WHILE):
