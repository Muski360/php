<?php
// Funcao calcula o salario total do funcionario.
function calcularSalarioTotal($salarioBase, $bonus) {
    return $salarioBase + $bonus;
}

// Funcao exibe os dados de um funcionario na tela.
function mostrarFuncionario($nome, $cargo, $salarioBase, $bonus) {
    $salarioTotal = calcularSalarioTotal($salarioBase, $bonus);

    echo "<div class='card'>";
    echo "<h2>$nome</h2>";
    echo "<p><strong>Cargo:</strong> $cargo</p>";
    echo "<p><strong>Salario base:</strong> R$ " . number_format($salarioBase, 2, ',', '.') . "</p>";
    echo "<p><strong>Bonus:</strong> R$ " . number_format($bonus, 2, ',', '.') . "</p>";
    echo "<p><strong>Salario total:</strong> R$ " . number_format($salarioTotal, 2, ',', '.') . "</p>";
    echo "</div>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema da Empresa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
        }

        h1 {
            color: #1f2937;
        }

        .card {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-bottom: 15px;
            padding: 15px;
            width: 100%;
        }

        .card h2 {
            margin-top: 0;
            color: #2563eb;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Sistema da Empresa</h1>
    <p>Lista de funcionarios cadastrados:</p>

    <?php
    mostrarFuncionario("Kaio", "Gerente", 4500, 6776);
    mostrarFuncionario("Lorenzo", "Analista", 3200, 67);
    mostrarFuncionario("Murilo", "Assistente", 2200, 67);
    ?>
</body>
</html>