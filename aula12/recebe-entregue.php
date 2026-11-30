<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "entregador") {
    header("Location: envio-login.php");
    exit;
}
$id = $_POST["id"] ?? 0;
$comando = $conexao->prepare("UPDATE entregas SET status = 'entregue' WHERE id = ? AND id_entregador = ? AND status = 'em_rota'");
$comando->execute([$id, $_SESSION["id_usuario"]]);
header("Location: minhas-entregas.php");
exit;
?>
