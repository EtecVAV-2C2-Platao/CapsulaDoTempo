
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minhas Cápsulas</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container pagina-capsulas">

    <section class="titulo-capsulas">
        <span class="subtitulo">SUAS MEMÓRIAS</span>

        <h1>Minhas Cápsulas</h1>

        <p>
            Aqui ficarão guardadas todas as suas cápsulas do tempo.
        </p>
    </section>

    <section class="capsulas-vazias">

        <h2>Nenhuma cápsula encontrada</h2>

        <p>
            Você ainda não criou nenhuma cápsula do tempo.
            Que tal guardar sua primeira lembrança?
        </p>

        <a href="criar_capsula.php" class="btn-primeira-capsula">
            Criar minha primeira cápsula
        </a>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
