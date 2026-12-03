
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cápsula do Tempo</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS próprio -->
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header class="container">
        <nav class="navbar navbar-expand-lg">

            <a class="navbar-brand logo" href="index.php">
                
                Cápsula do Tempo
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="menu">

                <ul class="navbar-nav align-items-lg-center">

                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-entrar">
                            Entrar
                        </a>
                    </li>
                </ul>

            </div>

        </nav>
    </header>


    <!-- Apresentação principal -->
    <main id="inicio" class="container">

        <section class="apresentacao row align-items-center">

            <!-- Texto -->
            <div class="col-lg-6 texto-apresentacao">

                <span class="subtitulo">
                    GUARDE MOMENTOS ESPECIAIS
                </span>

                <h1>
                    O tempo passa,<br>
                    suas memórias <span>permanecem.</span>
                </h1>

                <p>
                    Já imaginou guardar suas lembranças e poder
                    revivê-las no futuro?

                    Crie sua própria cápsula do tempo e guarde
                    fotos, mensagens e momentos importantes
                    para abrir quando desejar.
                </p>

                <a href="login.php" class="btn btn-entrar btn-principal">
                    ENTRAR
                    <span>→</span>
                </a>

                <div class="frase">
                    "Toda lembrança merece ser guardada."
                </div>

            </div>


            <!-- Ilustração da cápsula -->
            <div class="col-lg-6 area-capsula">

                <div class="decoracao decoracao-1"></div>
                <div class="decoracao decoracao-2"></div>

                <div class="capsula">

                    <div class="tampa"></div>

                    <div class="corpo-capsula">

                        <div class="detalhe-capsula">
                            <span>MEMÓRIAS</span>
                            <strong>DO TEMPO</strong>
                            <small>EST. 2026</small>
                        </div>

                    </div>

                    <div class="faixa-capsula"></div>

                </div>

                <span class="legenda-capsula">
                    UMA HISTÓRIA PARA O FUTURO
                </span>

            </div>

        </section>


        <!-- Sobre o projeto -->
        <section id="sobre" class="sobre text-center">

            <h2>O que é uma cápsula do tempo?</h2>

            <p>
                É uma maneira especial de guardar momentos do presente
                para recordar no futuro. Aqui você pode registrar
                suas histórias e criar lembranças que durarão por muito tempo.
            </p>

        </section>

    </main>


    <footer>
        <p>© 2026 Cápsula do Tempo | Guarde suas melhores lembranças.</p>
    </footer>


    <!-- JavaScript do Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
