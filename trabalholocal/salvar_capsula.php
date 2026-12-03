<?php
require_once "config/conexao.php";
require_once "config/funcoes.php";
exigir_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: criar_capsula.php");
    exit;
}

validar_csrf();

$titulo = trim($_POST["titulo"] ?? "");
$mensagem = trim($_POST["mensagem"] ?? "");
$dataAbertura = $_POST["data_abertura"] ?? "";

$dataValida = DateTime::createFromFormat("Y-m-d", $dataAbertura);
if (
    $titulo === "" || mb_strlen($titulo) > 150 ||
    $mensagem === "" ||
    !$dataValida || $dataValida->format("Y-m-d") !== $dataAbertura ||
    $dataAbertura <= date("Y-m-d")
) {
    $_SESSION["erro_capsula"] = "Preencha os campos corretamente e escolha uma data futura.";
    header("Location: criar_capsula.php");
    exit;
}

$arquivosSalvos = [];
$permitidos = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "INSERT INTO Capsulas (usuario_id, titulo, data_desbloqueio)
         VALUES (:usuario_id, :titulo, :data)"
    );
    $stmt->execute([
        ":usuario_id" => $_SESSION["usuario_id"],
        ":titulo" => $titulo,
        ":data" => $dataAbertura
    ]);

    $capsulaId = (int)$pdo->lastInsertId();

    $stmtMensagem = $pdo->prepare(
        "INSERT INTO Mensagens (capsula_id, conteudo) VALUES (:capsula_id, :conteudo)"
    );
    $stmtMensagem->execute([
        ":capsula_id" => $capsulaId,
        ":conteudo" => $mensagem
    ]);

    if (!empty($_FILES["imagens"]["name"][0])) {
        if (count($_FILES["imagens"]["name"]) > 5) {
            throw new RuntimeException("Você pode enviar no máximo 5 imagens.");
        }

        $diretorio = __DIR__ . "/uploads";
        if (!is_dir($diretorio) && !mkdir($diretorio, 0755, true)) {
            throw new RuntimeException("Não foi possível preparar a pasta de imagens.");
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $stmtFoto = $pdo->prepare(
            "INSERT INTO Fotos (capsula_id, nome_arquivo, caminho_arquivo, tipo_arquivo, tamanho_bytes)
             VALUES (:capsula_id, :nome, :caminho, :tipo, :tamanho)"
        );

        foreach ($_FILES["imagens"]["tmp_name"] as $i => $tmp) {
            $erroUpload = $_FILES["imagens"]["error"][$i];

            if ($erroUpload === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($erroUpload !== UPLOAD_ERR_OK) {
                throw new RuntimeException("Ocorreu um erro ao enviar uma imagem.");
            }

            $tamanho = (int)$_FILES["imagens"]["size"][$i];
            if ($tamanho > 5 * 1024 * 1024) {
                throw new RuntimeException("Cada imagem deve ter no máximo 5 MB.");
            }

            $mime = $finfo->file($tmp);
            if (!isset($permitidos[$mime])) {
                throw new RuntimeException("Formato de imagem não permitido.");
            }

            $nomeArquivo = bin2hex(random_bytes(16)) . "." . $permitidos[$mime];
            $destino = $diretorio . "/" . $nomeArquivo;

            if (!move_uploaded_file($tmp, $destino)) {
                throw new RuntimeException("Não foi possível salvar uma imagem.");
            }

            $arquivosSalvos[] = $destino;

            $stmtFoto->execute([
                ":capsula_id" => $capsulaId,
                ":nome" => basename($_FILES["imagens"]["name"][$i]),
                ":caminho" => "uploads/" . $nomeArquivo,
                ":tipo" => $mime,
                ":tamanho" => $tamanho
            ]);
        }
    }

    $pdo->commit();
    header("Location: capsulas.php?criada=sucesso");
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($arquivosSalvos as $arquivo) {
        if (is_file($arquivo)) {
            unlink($arquivo);
        }
    }
    $_SESSION["erro_capsula"] = $e instanceof RuntimeException
        ? $e->getMessage()
        : "Não foi possível salvar a cápsula.";
    header("Location: criar_capsula.php");
    exit;
}
