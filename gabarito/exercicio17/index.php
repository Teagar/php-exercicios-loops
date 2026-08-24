<?php
/** EXERCÍCIO 17 - Encontre o maior valor sem usar max(). */
$temperaturas = [21.5, 19.0, 25.3, 24.8, 22.1];
$maior = $temperaturas[0];
foreach ($temperaturas as $temperatura) {
    if ($temperatura > $maior) $maior = $temperatura;
}
echo "Maior: $maior" . PHP_EOL;
