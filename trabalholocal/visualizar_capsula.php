<?php
require_once "config/conexao.php";
require_once "config/funcoes.php";
exigir_login();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit("Cápsula inválida.");
}

$stmt = $pdo->prepare(
    "SELECT id, titulo, data_desbloqueio
     FROM Capsulas
     WHERE id = :id AND usuario_id = :usuario_id"
);
$stmt->execute([
    ":id" => $id,
    ":usuario_id" => $_SESSION["usuario_id"]
]);
$capsula = $stmt->fetch();

if (!$capsula) {
    http_response_code(404);
    exit("Cápsula não encontrada.");
}

$aberta = $capsula["data_desbloqueio"] <= date("Y-m-d");
$mensagens = [];
$fotos = [];

if ($aberta) {
    $stmt = $pdo->prepare("SELECT conteudo, data_criacao FROM Mensagens WHERE capsula_id = :id");
    $stmt->execute([":id" => $id]);
    $mensagens = $stmt->fetchAll();

    $stmt = $pdo->prepare("SELECT caminho_arquivo, nome_arquivo FROM Fotos WHERE capsula_id = :id");
    $stmt->execute([":id" => $id]);
    $fotos = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($capsula["titulo"]) ?> | Cápsula do Tempo</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<?php include "header.php"; ?>
<main class="container pagina-criar">
    <section class="formulario-capsula">
        <span class="subtitulo">SUA MEMÓRIA</span>
        <h1><?= e($capsula["titulo"]) ?></h1>
        <p>Data de abertura: <?= e(date("d/m/Y", strtotime($capsula["data_desbloqueio"]))) ?></p>

        <?php if (!$aberta): ?>
            <div class="capsulas-vazias">
                <h2>Esta cápsula ainda está fechada.</h2>
                <p>O conteúdo ficará disponível na data escolhida. Volte depois!</p>
            </div>
        <?php else: ?>
            <?php foreach ($mensagens as $mensagem): ?>
                <div class="mensagem-capsula">
                    <p><?= nl2br(e($mensagem["conteudo"])) ?></p>
                </div>
            <?php endforeach; ?>

            <?php if ($fotos): ?>
                <h2>Fotografias</h2>
                <div class="galeria-fotos">
                    <?php foreach ($fotos as $foto): ?>
                        <figure>
                            <img src="<?= e($foto["caminho_arquivo"]) ?>" alt="<?= e($foto["nome_arquivo"]) ?>">
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <a href="capsulas.php" class="btn-voltar">Voltar às cápsulas</a>
    </section>
</main>
<?php include "footer.php"; ?>
</body>
</html>
