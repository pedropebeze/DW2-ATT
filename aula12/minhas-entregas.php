<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "entregador") {
    header("Location: envio-login.php");
    exit;
}
$comando = $conexao->prepare("SELECT * FROM entregas WHERE id_entregador = ?");
$comando->execute([$_SESSION["id_usuario"]]);
$entregas = $comando->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minhas entregas</title>
</head>
<body>
    <h2>Minhas entregas</h2>
    <p>Ola, <?php echo htmlspecialchars($_SESSION["nome"]); ?>!</p>
    <p><a href="entregador.php">Entregas disponiveis</a> | <a href="sair.php">Sair</a></p>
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
        <?php if ($entrega["status"] == "em_rota") { ?>
        <form action="recebe-entregue.php" method="post">
            <input type="hidden" name="id" value="<?php echo $entrega['id']; ?>">
            <input type="submit" value="Marcar como entregue">
        </form>
        <?php } ?>
    <?php } ?>
</body>
</html>
