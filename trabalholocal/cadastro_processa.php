<?php
require_once "config/conexao.php";
require_once "config/funcoes.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit;
}

validar_csrf();

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$confirmar = $_POST["confirmar_senha"] ?? "";

if ($nome === "" || mb_strlen($nome) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    mb_strlen($email) > 150 ||
    strlen($senha) < 8 ||
    $senha !== $confirmar) {
    $_SESSION["erro_cadastro"] = "Confira os dados. A senha precisa ter pelo menos 8 caracteres e as duas senhas devem coincidir.";
    header("Location: cadastro.php");
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO Usuarios (nome, email, senha_hash) VALUES (:nome, :email, :senha)"
    );
    $stmt->execute([
        ":nome" => $nome,
        ":email" => $email,
        ":senha" => password_hash($senha, PASSWORD_DEFAULT)
    ]);

    header("Location: login.php?cadastro=sucesso");
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        $_SESSION["erro_cadastro"] = "Este e-mail já está cadastrado.";
    } else {
        $_SESSION["erro_cadastro"] = "Não foi possível concluir o cadastro.";
    }
    header("Location: cadastro.php");
    exit;
}
