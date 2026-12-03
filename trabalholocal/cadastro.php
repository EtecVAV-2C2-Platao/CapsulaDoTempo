<?php
require_once "config/funcoes.php";
$erro = $_SESSION["erro_cadastro"] ?? "";
unset($_SESSION["erro_cadastro"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | Cápsula do Tempo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body class="pagina-autenticacao">
<header class="container cadastro-header">
    <nav class="navbar">
        <a class="navbar-brand logo" href="index.php">Cápsula do Tempo</a>
        <a href="login.php" class="btn btn-entrar">Entrar</a>
    </nav>
</header>
<main class="cadastro-main container">
    <section class="cadastro-card conteudo">
        <span class="subtitulo">COMECE A GUARDAR SUAS HISTÓRIAS</span>
        <h1>Crie sua conta</h1>
        <p>Um lugar para guardar lembranças que merecem atravessar o tempo.</p>

        <?php if ($erro): ?><p class="mensagem-erro"><?= e($erro) ?></p><?php endif; ?>

        <form action="cadastro_processa.php" method="POST" class="cadastro-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <p class="campo">
                <label for="nome">Nome completo:</label>
                <input type="text" id="nome" name="nome" maxlength="100" autocomplete="name" required>
            </p>
            <p class="campo">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" maxlength="150" autocomplete="email" required>
            </p>
            <p class="campo">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" minlength="8" autocomplete="new-password" required>
                <small>Use pelo menos 8 caracteres.</small>
            </p>
            <p class="campo">
                <label for="confirmar_senha">Confirmar senha:</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="8" autocomplete="new-password" required>
            </p>
            <button type="submit">CRIAR CONTA</button>
        </form>
        <p class="cadastro-login">Já possui uma conta? <a href="login.php">Entrar</a></p>
        <a href="index.php">← Voltar para o início</a>
    </section>
</main>
<?php include "footer.php"; ?>
</body>
</html>
