<?php

$produtos = [
    ["nome" => "Arroz", "quantidade" => 5, "preco_unitario" => 22.50],
    ["nome" => "Feijão", "quantidade" => 3, "preco_unitario" => 8.90],
    ["nome" => "Óleo de Soja", "quantidade" => 10, "preco_unitario" => 7.80],
    ["nome" => "Açúcar", "quantidade" => 4, "preco_unitario" => 4.50]
];

echo "--------------------------------------------------------\n";
echo "| Produto        | Quantidade | Preço Unit. | Total      |\n";
echo "--------------------------------------------------------\n";

foreach ($produtos as $produto) {
    $total = $produto["quantidade"] * $produto["preco_unitario"];

    printf(
        "| %-14s | %-10d | R$ %-9.2f | R$ %-8.2f |\n",
        $produto["nome"],
        $produto["quantidade"],
        $produto["preco_unitario"],
        $total
    );
}

echo "--------------------------------------------------------\n";

?>