<?php

function celsiusParaFahrenheit($celsius) {
    return ($celsius * 9 / 5) + 32;
}

function fahrenheitParaCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5 / 9;
}

echo "Escolha a conversão desejada:\n";
echo "1. Celsius -> Fahrenheit\n";
echo "2. Fahrenheit -> Celsius\n";
$opcao = (int)readline("Opção: ");

if ($opcao == 1) {
    $tempCelsius = (float)readline("Digite a temperatura em Celsius: ");
    $tempFahrenheit = celsiusParaFahrenheit($tempCelsius);
    echo "$tempCelsius °C equivalem a " . number_format($tempFahrenheit, 2) . " °F\n";
} elseif ($opcao == 2) {
    $tempFahrenheit = (float)readline("Digite a temperatura em Fahrenheit: ");
    $tempCelsius = fahrenheitParaCelsius($tempFahrenheit);
    echo "$tempFahrenheit °F equivalem a " . number_format($tempCelsius, 2) . " °C\n";
} else {
    echo "Opção inválida.\n";
}

?>