<?php
require "conexao.php";

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$tipo = $_POST["tipo"] ?? "";
$senhaUsuario = $_POST["senha"] ?? "";

if ($nome == "" || $email == "" || $tipo == "" || $senhaUsuario == "") {
    die('Preencha todos os campos. <a href="envio-cadastro.php">Voltar</a>');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || ($tipo != "consumidor" && $tipo != "entregador")) {
    die('E-mail ou tipo invalido. <a href="envio-cadastro.php">Voltar</a>');
}

$comando = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
$comando->execute([$email]);

if ($comando->fetch()) {
    echo 'Este e-mail ja esta cadastrado. <a href="envio-login.php">Entrar</a>';
} else {
    $senhaUsuario = hash("sha256", $senhaUsuario);
    $comando = $conexao->prepare("INSERT INTO usuarios (nome, email, tipo, senha) VALUES (?, ?, ?, ?)");
    $comando->execute([$nome, $email, $tipo, $senhaUsuario]);
    echo 'Usuario cadastrado! <a href="envio-login.php">Fazer login</a>';
}
?>
