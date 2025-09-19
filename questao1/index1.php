<?php

$frutas = [];

echo "Digite o nome de 5 frutas:\n";

for ($i = 0; $i < 5; $i++) {
    $frutas[] = readline("Fruta " . ($i + 1) . ": ");
}

sort($frutas);

echo "\nFrutas em ordem alfabética:\n";
foreach ($frutas as $fruta) {
    echo $fruta . "\n";
}

?>