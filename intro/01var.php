<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Informações do cliente:</h1>
    <?php
    $nome = "Jorge";
    $idade = 17;
    $telefone = 1999999890;
    $estadoCivil = true;

    
    echo "<strong>Seu nome é:</strong> $nome.</br><strong>Você tem</strong> $idade anos.</br><strong>Telefone é</strong> $telefone.</br>";
    echo "<strong>Casado: </strong>", ($estadoCivil ? "Sim" : "Não");
?>
    

</body>
</html>