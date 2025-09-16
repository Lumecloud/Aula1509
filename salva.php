<?php

$servername = 'localhost';
$banco = 'Ads';
$username = 'root';
$password = '';

$nome = $_GET['nome'];
$senha = $_GET['senha'];

$conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);

$comando = "INSERT INTO `alunos` (`Id`, `Nome`, `Senha`) VALUES (NULL, :nome, :senha)";

$sth = $conexao->prepare($comando);
$resultado = $sth->execute(['nome' => $nome, 'senha' => $senha]);

if($resultado){
    echo "Registro inserido com sucesso!";
} else {
    echo "Erro ao inserir.";
}

?>

