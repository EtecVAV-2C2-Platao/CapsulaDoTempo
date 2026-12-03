
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar Cápsula</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container pagina-criar">

    <section class="formulario-capsula">

        <span class="subtitulo">NOVA MEMÓRIA</span>

        <h1>Criar Cápsula do Tempo</h1>

        <p class="descricao-formulario">
            Guarde uma mensagem especial para ser lembrada no futuro.
        </p>

        <form action="salvar_capsula.php" method="POST" enctype="multipart/form-data">

            <div class="campo-capsula">
                <label for="titulo">Nome da cápsula</label>
                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    placeholder="Ex: Minhas lembranças de 2026"
                    required
                >
            </div>

            <div class="campo-capsula">
                <label for="mensagem">Sua mensagem</label>
                <textarea
                    id="mensagem"
                    name="mensagem"
                    rows="6"
                    placeholder="Escreva aqui suas lembranças, sonhos e desejos..."
                    required
                ></textarea>
            </div>

            <div class="campo-capsula">
                <label for="imagens">Adicionar imagens à cápsula</label>
                <input
                    type="file"
                    id="imagens"
                    name="imagens[]"
                    accept="image/png, image/jpeg, image/webp"
                    multiple
                >
                <small class="ajuda-imagem">
                    Você pode selecionar várias imagens.
                </small>
            </div>

            <div class="campo-capsula">
                <label for="data_criacao">Data de criação</label>
                <input
                    type="date"
                    id="data_criacao"
                    name="data_criacao"
                    required
                >
            </div>

            <div class="campo-capsula">
                <label for="data_abertura">Data para abrir a cápsula</label>
                <input
                    type="date"
                    id="data_abertura"
                    name="data_abertura"
                    required
                >
            </div>

            <div class="botoes-capsula">

                <a href="dashboard.php" class="btn-voltar">
                    Voltar
                </a>

                <button type="submit" class="btn-salvar">
                    Criar Cápsula
                </button>

            </div>

        </form>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
