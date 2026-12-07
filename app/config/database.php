<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "pagDoe";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}
//para usar caracteres
$conexao->set_charset("utf8mb4");

?>