<?php
session_start();
require "conexao.php";

$email = trim($_POST["email"] ?? "");
$senhaUsuario = $_POST["senha"] ?? "";
$senhaUsuario = hash("sha256", $senhaUsuario);

$comando = $conexao->prepare("SELECT id, nome, tipo FROM usuarios WHERE email = ? AND senha = ?");
$comando->execute([$email, $senhaUsuario]);
$dados = $comando->fetch(PDO::FETCH_ASSOC);

if ($dados) {
    $_SESSION["id_usuario"] = $dados["id"];
    $_SESSION["nome"] = $dados["nome"];
    $_SESSION["tipo"] = $dados["tipo"];

    if ($dados["tipo"] == "consumidor") {
        header("Location: consumidor.php");
    } elseif ($dados["tipo"] == "entregador") {
        header("Location: entregador.php");
    } else {
        header("Location: gerente.php");
    }
    exit;
}

echo 'E-mail ou senha incorretos. <a href="envio-login.php">Tentar novamente</a>';
?>
