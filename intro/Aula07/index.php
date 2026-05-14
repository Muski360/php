<?php

// Dados principais da empresa em um array associativo.
$empresa = [
    "nome" => "Tech Solucoes",
    "cnpj" => "12.345.678/0001-90",
    "cidade" => "Sao Paulo",
    "area" => "Tecnologia"
];

echo "DADOS DA EMPRESA\n----------------\n";

// Percorre os dados da empresa usando foreach.
foreach ($empresa as $campo => $valor) {
    echo ucfirst($campo) . ": " . $valor . "\n";
}

?>