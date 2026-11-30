<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "consumidor") {
    header("Location: envio-login.php");
    exit;
}

$largura = $_POST["largura"] ?? 0;
$altura = $_POST["altura"] ?? 0;
$profundidade = $_POST["profundidade"] ?? 0;
$peso = $_POST["peso"] ?? 0;
$sensivel = $_POST["sensivel"] ?? "";

if (!is_numeric($largura) || !is_numeric($altura) || !is_numeric($profundidade) || !is_numeric($peso) || $largura <= 0 || $altura <= 0 || $profundidade <= 0 || $peso <= 0 || ($sensivel != "sim" && $sensivel != "nao")) {
    die('Dados invalidos. <a href="envio-entrega.php">Voltar</a>');
}

$comando = $conexao->prepare("INSERT INTO entregas (id_consumidor, id_entregador, largura, altura, profundidade, peso, sensivel, status) VALUES (?, NULL, ?, ?, ?, ?, ?, 'disponivel')");
$comando->execute([$_SESSION["id_usuario"], $largura, $altura, $profundidade, $peso, $sensivel]);
echo 'Entrega solicitada! <a href="consumidor.php">Voltar</a>';
?>
