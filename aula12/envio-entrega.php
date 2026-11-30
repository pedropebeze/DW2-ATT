<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "consumidor") {
    header("Location: envio-login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Solicitar entrega</title>
</head>
<body>
    <h2>Solicitar entrega</h2>
    <form action="recebe-entrega.php" method="post">
        Largura (cm): <input type="number" name="largura" min="0.01" step="0.01" required><br><br>
        Altura (cm): <input type="number" name="altura" min="0.01" step="0.01" required><br><br>
        Profundidade (cm): <input type="number" name="profundidade" min="0.01" step="0.01" required><br><br>
        Peso (kg): <input type="number" name="peso" min="0.01" step="0.01" required><br><br>
        Conteudo sensivel: <select name="sensivel">
            <option value="nao">Nao</option>
            <option value="sim">Sim</option>
        </select><br><br>
        <input type="submit" value="Solicitar">
    </form>
    <p><a href="consumidor.php">Voltar</a></p>
</body>
</html>
