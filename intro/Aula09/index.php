<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <h1>Login da plataforma Muri.</h1>
    <h3>Melhor plataforma do Brasil.</h3>
    <!-- Formulário com POST, chamando processa.php -->
    <div class='card'>
    <form method="POST" action="processa.php">
        <label>Nome:</label> 
        <input type="text" name="nome" id="nome" placeholder="Digite seu nome..." required><br>

        <label>Email:</label>
        <input type="email" name="email" id="email" placeholder="Digite seu email..." required><br>

        <label>Senha:</label>
        <input type="password" name="senha" id="senha" required><br>
        <input class="submit" type="submit" value="Logar" >
    </form>
</div>
</body>
</html>