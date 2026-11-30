<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "barreentregas";

$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);
?>
