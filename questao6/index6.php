<?php

function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return M_PI * ($raio * $raio);
}

echo "Cálculo de Área\n";
echo "1. Quadrado\n";
echo "2. Retângulo\n";
echo "3. Círculo\n";
$figura = (int)readline("Escolha a figura geométrica: ");

switch ($figura) {
    case 1: 
        $lado = (float)readline("Digite o lado do quadrado: ");
        $area = areaQuadrado($lado);
        echo "A área do quadrado é: " . number_format($area, 2) . "\n";
        break;

    case 2: 
        $base = (float)readline("Digite a base do retângulo: ");
        $altura = (float)readline("Digite a altura do retângulo: ");
        $area = areaRetangulo($base, $altura);
        echo "A área do retângulo é: " . number_format($area, 2) . "\n";
        break;

    case 3: 
        $raio = (float)readline("Digite o raio do círculo: ");
        $area = areaCirculo($raio);
        echo "A área do círculo é: " . number_format($area, 2) . "\n";
        break;

    default:
        echo "Opção inválida.\n";
        break;
}

?>