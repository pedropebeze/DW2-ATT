<?php
session_start();
require "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] != "gerente") {
    header("Location: envio-login.php");
    exit;
}
$status = $_GET["status"] ?? "";
$sql = "SELECT entregas.*, c.nome AS consumidor, e.nome AS entregador FROM entregas JOIN usuarios c ON c.id = entregas.id_consumidor LEFT JOIN usuarios e ON e.id = entregas.id_entregador";
if ($status == "") {
    $comando = $conexao->query($sql);
} else {
    $comando = $conexao->prepare($sql . " WHERE entregas.status = ?");
    $comando->execute([$status]);
}
$entregas = $comando->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do gerente</title>
</head>
<body>
    <h2>Painel do gerente</h2>
    <p>Ola, <?php echo htmlspecialchars($_SESSION["nome"]); ?>!</p>
    <p><a href="sair.php">Sair</a></p>
    <form action="gerente.php" method="get">
        Status: <select name="status">
            <option value="">Todos</option>
            <?php foreach (["disponivel", "em_rota", "entregue", "cancelado"] as $opcao) { ?>
                <option value="<?php echo $opcao; ?>" <?php if ($status == $opcao) echo "selected"; ?>><?php echo $opcao; ?></option>
            <?php } ?>
        </select>
        <input type="submit" value="Filtrar">
    </form>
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
        <p>Consumidor: <?php echo htmlspecialchars($entrega["consumidor"]); ?></p>
        <p>Entregador: <?php echo htmlspecialchars($entrega["entregador"] ?? "Nao definido"); ?></p>
        <?php if ($entrega["status"] == "disponivel" || $entrega["status"] == "em_rota") { ?>
        <form action="recebe-cancelar.php" method="post">
            <input type="hidden" name="id" value="<?php echo $entrega['id']; ?>">
            <input type="submit" value="Cancelar">
        </form>
        <?php } ?>
        <form action="recebe-excluir.php" method="post">
            <input type="hidden" name="id" value="<?php echo $entrega['id']; ?>">
            <input type="submit" value="Excluir">
        </form>
    <?php } ?>
</body>
</html>
