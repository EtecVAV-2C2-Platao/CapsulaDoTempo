<?php
require_once "config/funcoes.php";
$erro = $_SESSION["erro_login"] ?? "";
unset($_SESSION["erro_login"]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Cápsula do Tempo</title>
    <link rel="stylesheet" href="index.css">
</head>
<body class="pagina-autenticacao">
<main class="conteudo">
    <p class="chamada">CÁPSULA DO TEMPO</p>
    <h1>Entrar</h1>

    <?php if (isset($_GET["cadastro"])): ?>
        <p class="mensagem-sucesso">Cadastro realizado! Faça seu login.</p>
    <?php endif; ?>
    <?php if ($erro): ?><p class="mensagem-erro"><?= e($erro) ?></p><?php endif; ?>

    <form action="login_processa.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <p class="campo">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" autocomplete="email" required>
        </p>
        <p class="campo">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" autocomplete="current-password" required>
        </p>
        <button type="submit">ENTRAR</button>
    </form>
    <p class="cadastro-login">Ainda não possui conta? <a href="cadastro.php">Cadastre-se</a></p>
    <a href="index.php">← Voltar ao início</a>
</main>
</body>
</html>
