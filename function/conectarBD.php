<?php 

$server = "localhost";
$user = "root";
$pass = "";
$db = "projeto_jogo";

$conexao = new mysqli($server , $user , $pass , $db );

if($conexao->connect_error){
    die ("Conexão falhou" . $conexao->connect_error);
}

?>