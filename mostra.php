<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostra logins</title>
</head>
<body>
    <?php
        $servername = 'localhost';
        $banco = 'Ads';
        $username = 'root';
        $password = '';
    
        $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
    
        $comando = "SELECT * FROM `alunos`";
    
        $resultado = $conexao->query($comando);
    
        foreach($resultado as $linha) {
        echo "Nome: ".$linha['Nome'];
        echo ". Senha: ".$linha['Senha'];
        echo "<br>";
        }
    ?>
</body>
</html>