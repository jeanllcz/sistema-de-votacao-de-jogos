<?php
$host = "localhost";
$usuario = "jean";
$senha = "1234";
$banco = "votacao_jogos";

$conn = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>