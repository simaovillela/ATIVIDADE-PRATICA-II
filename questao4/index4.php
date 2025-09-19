<?php

function preencherMatriz($nomeMatriz) {
    echo "Preencha a $nomeMatriz:\n";
    $matriz = [];
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $matriz[$i][$j] = (int)readline("Digite o valor para a posição [$i][$j]: ");
        }
    }
    return $matriz;
}

function somarMatrizes($matriz1, $matriz2) {
    $resultado = [];
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
        }
    }
    return $resultado;
}

function exibirMatriz($matriz) {
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            echo $matriz[$i][$j] . "\t";
        }
        echo "\n";
    }
}

$matrizA = preencherMatriz("Matriz A");
$matrizB = preencherMatriz("Matriz B");

$matrizSoma = somarMatrizes($matrizA, $matrizB);

echo "\nMatriz Resultante (Soma de A + B):\n";
exibirMatriz($matrizSoma);

?>