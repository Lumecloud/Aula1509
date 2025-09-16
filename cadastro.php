<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
<form action="dadosCadastro.php">
        <label for="">Usuário:</label>
        <!-- $_GET['nome'] -->
        <input type="text" name="usuario"><br><br>
        <label for="">Nome:</label>
        <input type="text" name="nome"><br><br>
        <label for="">Senha:</label>
        <input type="password" name="senha"><br><br>
        <label for="">Nascimento:</label>
        <input type="date" name="nascimento"><br><br>
        <label for="">CEP:</label>
        <input type="text" name="cep"><br><br>
        <label for="">Numero:</label>
        <input type="Number" name="numero"><br><br>
        <input type="submit">
    </form>
</body>
</html>