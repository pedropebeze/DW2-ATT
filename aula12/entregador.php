<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "entregador") {
    header("Location: envio-login.php");
    exit;
}
$comando = $conexao->query("SELECT * FROM entregas WHERE status = 'disponivel'");
$entregas = $comando->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Entregas disponiveis</title>
</head>
<body>
    <h2>Entregas disponiveis</h2>
    <p>Ola, <?php echo htmlspecialchars($_SESSION["nome"]); ?>!</p>
    <p><a href="minhas-entregas.php">Minhas entregas</a> | <a href="sair.php">Sair</a></p>
    <?php if (count($entregas) == 0) { ?>
        <p>Nenhuma entrega encontrada.</p>
    <?php } ?>
    <?php foreach ($entregas as $entrega) { ?>
        <hr>
        <p>Entrega: <?php echo $entrega["id"]; ?></p>
        <p>Dimensoes: <?php echo $entrega["largura"]; ?> x <?php echo $entrega["altura"]; ?> x <?php echo $entrega["profundidade"]; ?> cm</p>
        <p>Peso: <?php echo $entrega["peso"]; ?> kg</p>
        <?php if ($entrega["sensivel"] == "sim") { ?>
            <p style="color: red;"><b>Atencao: conteudo sensivel!</b></p>
        <?php } else { ?>
            <p>Conteudo sensivel: Nao</p>
        <?php } ?>
        <p>Status: <?php echo $entrega["status"]; ?></p>
        <form action="recebe-aceitar.php" method="post">
            <input type="hidden" name="id" value="<?php echo $entrega['id']; ?>">
            <input type="submit" value="Aceitar Entrega">
        </form>
    <?php } ?>
</body>
</html>
