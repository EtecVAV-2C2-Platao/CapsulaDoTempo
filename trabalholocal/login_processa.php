<?php
require_once "config/conexao.php";
require_once "config/funcoes.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

validar_csrf();

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

$stmt = $pdo->prepare("SELECT id, nome, senha_hash FROM Usuarios WHERE email = :email");
$stmt->execute([":email" => $email]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($senha, $usuario["senha_hash"])) {
    $_SESSION["erro_login"] = "E-mail ou senha incorretos.";
    header("Location: login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION["usuario_id"] = (int)$usuario["id"];
$_SESSION["usuario_nome"] = $usuario["nome"];

header("Location: dashboard.php");
exit;
