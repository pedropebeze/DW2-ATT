<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "entregador") {
    header("Location: envio-login.php");
    exit;
}
$id = $_POST["id"] ?? 0;
$comando = $conexao->prepare("UPDATE entregas SET id_entregador = ?, status = 'em_rota' WHERE id = ? AND status = 'disponivel'");
$comando->execute([$_SESSION["id_usuario"], $id]);
header("Location: minhas-entregas.php");
exit;
?>
