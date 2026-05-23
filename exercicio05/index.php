<?php
/**
 * =============================================
 * EXERCÍCIO 05 - Playlist de Músicas (Tempo Total)
 * =============================================
 * 
 * CONTEXTO:
 * Você está montando uma playlist para ouvir no ônibus/carro.
 * Quer saber o tempo total e se dá tempo de ouvir tudo no trajeto!
 * 
 * INSTRUÇÕES:
 * 1. Peça o NOME DA PLAYLIST usando readline()
 * 2. Peça quantas MÚSICAS a playlist terá (máximo 10) usando readline()
 * 3. Use IF/ELSE para validar:
 *    - Se for menor que 1 ou maior que 10: "Erro: Entre 1 e 10 músicas!"
 *    - Senão: prossiga
 * 4. Use um LOOP para pedir os dados de cada música:
 *    a. "Música [N]/[TOTAL] - Nome: " (readline)
 *    b. "Duração em minutos: " (readline)
 *    c. Use SWITCH para classificar o gênero:
 *       [1] Pop  [2] Rock  [3] Sertanejo  [4] Rap  [5] Outro
 *    d. Use IF/ELSEIF/ELSE para classificar a duração:
 *       - Até 2 min: "Música curta"
 *       - 3 a 4 min: "Duração padrão"
 *       - 5 min ou mais: "Música longa"
 *    e. Acumule o tempo total
 *    f. Use concatenação para exibir:
 *       "[N]. [NOME] ([GENERO]) — [DURAÇÃO] min — [CLASSIFICAÇÃO]"
 * 5. Ao final, exiba:
 *    "=== PLAYLIST: [NOME] ==="
 *    "Total de músicas: [QTD]"
 *    "Tempo total: [TOTAL] minutos"
 * 6. Peça o tempo do TRAJETO em minutos usando readline()
 * 7. Use IF/ELSEIF/ELSE para comparar:
 *    - Se tempo playlist < trajeto: "Sobram [X] minutos. Adicione mais músicas!"
 *    - Se tempo playlist == trajeto: "Perfeito! A playlist cabe exatamente no trajeto!"
 *    - Se tempo playlist > trajeto: "A playlist é [X] minutos maior que o trajeto."
 * 
 * RESOLVA ESTE EXERCÍCIO 3 VEZES: for.php, while.php, dowhile.php
 * 
 * EXEMPLO DE SAÍDA:
 * ---
 * === MONTAR PLAYLIST ===
 * 
 * Nome da playlist: Viagem SP
 * Quantas músicas (1-10)? 3
 * 
 * Música 1/3 - Nome: Blinding Lights
 * Duração em minutos: 4
 * Gênero: [1]Pop [2]Rock [3]Sertanejo [4]Rap [5]Outro
 * Opção: 1
 * 1. Blinding Lights (Pop) - 4 min - Duração padrão
 * 
 * Música 2/3 - Nome: Bohemian Rhapsody
 * Duração em minutos: 6
 * Gênero: [1]Pop [2]Rock [3]Sertanejo [4]Rap [5]Outro
 * Opção: 2
 * 2. Bohemian Rhapsody (Rock) - 6 min - Música longa
 * 
 * Música 3/3 - Nome: Tá Rocheda
 * Duração em minutos: 3
 * Gênero: [1]Pop [2]Rock [3]Sertanejo [4]Rap [5]Outro
 * Opção: 3
 * 3. Tá Rocheda (Sertanejo) - 3 min - Duração padrão
 * 
 * === PLAYLIST: Viagem SP ===
 * Total de músicas: 3
 * Tempo total: 13 minutos
 * 
 * Qual o tempo do seu trajeto (minutos)? 20
 * Sobram 7 minutos. Adicione mais músicas!
 * ---
 */

// Escreva seu código aqui (versão FOR / WHILE / DO WHILE):
