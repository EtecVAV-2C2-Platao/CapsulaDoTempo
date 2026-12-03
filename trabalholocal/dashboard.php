<?php
require_once "config/conexao.php";
require_once "config/funcoes.php";
exigir_login();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM Capsulas WHERE usuario_id = :id");
$stmt->execute([":id" => $_SESSION["usuario_id"]]);
$totalCapsulas = (int)$stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Cápsula do Tempo</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<?php include "header.php"; ?>
<main class="container dashboard">
    <section class="texto-apresentacao">
        <span class="subtitulo">DASHBOARD</span>
        <h1>Bem-vindo, <?= e($_SESSION["usuario_nome"]) ?>!</h1>
        <p>Aqui você pode gerenciar suas cápsulas do tempo, adicionar novas lembranças e acessar suas memórias guardadas.</p>
        <p>Você possui <strong><?= $totalCapsulas ?></strong> cápsula(s).</p>
        <a href="criar_capsula.php" class="btn btn-entrar">Criar Nova Cápsula</a>
        <a href="capsulas.php" class="btn btn-entrar">Ver minhas cápsulas</a>
    </section>
</main>
<?php include "footer.php"; ?>
</body>
</html>

