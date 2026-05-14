<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
    <title>Cadastro Cliente</title>
</head>
<body>
    <form method="POST">
        <label>Nome: </label>
        <input type="text" name="nome"
        id="nome"><br>
        <label>Email: </label>
        <input type="email" name="email"
        id="email"><br>
        <label>Mensagem: </label>
        <input type="text" name="msg" id="msg"><br>
        <input type="reset" value="Limpar">
        <input type="submit" value="Enviar">
    </form>
    <h2> Dados recebidos: </h2>
    <hr>
    <?php
    //Declarando as variáveis
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $msg = $_POST["msg"];

    echo "Nome: $nome <br>";
    echo "Nome: $email <br>";
    echo "Nome: $msg <br>";
    ?>


   
</body>
</html>