<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "gerente") {
    header("Location: envio-login.php");
    exit;
}
$id = $_POST["id"] ?? 0;
$comando = $conexao->prepare("UPDATE entregas SET status = 'cancelado' WHERE id = ? AND status IN ('disponivel', 'em_rota')");
$comando->execute([$id]);
header("Location: gerente.php");
exit;
?>
