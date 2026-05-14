<link rel="stylesheet" href="style.css">

<?php 
    echo "<h1>Login realizado com sucesso!</h1>";

    function exibirCampo($label, $valor) {
        echo "<div class='card'>";
        echo "<strong>$label</strong> $valor <br>";
        echo "</div>";
    }

    if (isset($_POST["nome"], $_POST["email"], $_POST["senha"])) {
        exibirCampo("Nome: ", $_POST["nome"]);
        exibirCampo("Email: ", $_POST["email"]);

        $senhaMascarada = str_repeat("*", strlen($_POST["senha"]));
        exibirCampo("Senha: ", $senhaMascarada);
    }
?>