<?php
require_once "config/conexao.php";
require_once "config/funcoes.php";
exigir_login();

$stmt = $pdo->prepare(
    "SELECT id, titulo, data_criacao, data_desbloqueio
     FROM Capsulas
     WHERE usuario_id = :usuario_id
     ORDER BY data_criacao DESC"
);
$stmt->execute([":usuario_id" => $_SESSION["usuario_id"]]);
$capsulas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minhas Cápsulas</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<?php include "header.php"; ?>
<main class="container pagina-capsulas">
    <section class="titulo-capsulas">
        <span class="subtitulo">SUAS MEMÓRIAS</span>
        <h1>Minhas Cápsulas</h1>
        <p>Aqui ficam guardadas todas as suas cápsulas do tempo.</p>
    </section>

    <?php if (isset($_GET["criada"])): ?>
        <p class="mensagem-sucesso">Sua cápsula foi criada!</p>
    <?php endif; ?>

    <?php if (!$capsulas): ?>
        <section class="capsulas-vazias">
            <h2>Nenhuma cápsula encontrada</h2>
            <p>Você ainda não criou nenhuma cápsula do tempo. Que tal guardar sua primeira lembrança?</p>
            <a href="criar_capsula.php" class="btn-primeira-capsula">Criar minha primeira cápsula</a>
        </section>
    <?php else: ?>
        <section class="lista-capsulas">
            <?php foreach ($capsulas as $capsula): ?>
                <?php $aberta = $capsula["data_desbloqueio"] <= date("Y-m-d"); ?>
                <article class="cartao-capsula">
                    <h2><?= e($capsula["titulo"]) ?></h2>
                    <p>Desbloqueio: <?= e(date("d/m/Y", strtotime($capsula["data_desbloqueio"]))) ?></p>
                    <p><?= $aberta ? "Cápsula desbloqueada" : "Cápsula ainda fechada" ?></p>
                    <a class="btn-primeira-capsula" href="visualizar_capsula.php?id=<?= (int)$capsula["id"] ?>">
                        <?= $aberta ? "Abrir cápsula" : "Ver detalhes" ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>
<?php include "footer.php"; ?>
</body>
</html>
