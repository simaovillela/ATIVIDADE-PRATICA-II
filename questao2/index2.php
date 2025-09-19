<?php

$numeros = [];
$pares = [];
$impares = [];

echo "Digite 10 números inteiros:\n";

for ($i = 0; $i < 10; $i++) {
    $numeros[] = (int)readline("Número " . ($i + 1) . ": ");
}

foreach ($numeros as $numero) {
    if ($numero % 2 == 0) {
        $pares[] = $numero;
    } else {
        $impares[] = $numero;
    }
}

echo "\nNúmeros Pares:\n";
print_r($pares);

echo "\nNúmeros Ímpares:\n";
print_r($impares);

?>