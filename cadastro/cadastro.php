<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | Cápsula do Tempo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    <header class="container cadastro-header">
        <nav class="navbar">
            <a class="navbar-brand logo" href="index.php">Cápsula do Tempo</a>
            <a href="login.php" class="btn btn-entrar">Entrar</a>
        </nav>
    </header>

    <main class="cadastro-main container">
        <section class="cadastro-card">
            <span class="subtitulo">COMECE A GUARDAR SUAS HISTÓRIAS</span>
            <h1>Crie sua <span>conta</span></h1>
            <p class="cadastro-intro">Um lugar para guardar lembranças que merecem atravessar o tempo.</p>

            <form action="cadastro_processa.php" method="POST" class="cadastro-form">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" placeholder="Como podemos te chamar?" autocomplete="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="seuemail@exemplo.com" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha" placeholder="Crie uma senha" autocomplete="new-password" minlength="8" required>
                    <small class="form-text">Use pelo menos 8 caracteres.</small>
                </div>
                <div class="mb-4">
                    <label for="confirmar_senha" class="form-label">Confirmar senha</label>
                    <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" placeholder="Digite a senha novamente" autocomplete="new-password" minlength="8" required>
                    <small id="senha-aviso" class="form-text" aria-live="polite"></small>
                </div>
                <button type="submit" class="btn btn-entrar btn-cadastro">CRIAR CONTA <span>→</span></button>
            </form>

            <div class="cadastro-login">Já possui uma conta? <a href="login.php">Entrar</a></div>
            <a class="voltar-inicio" href="index.php">← Voltar para o início</a>
        </section>
        <div class="cadastro-frase">“Toda lembrança merece ser guardada.”</div>
    </main>

    <script>
        const form = document.querySelector('.cadastro-form');
        const senha = document.getElementById('senha');
        const confirmar = document.getElementById('confirmar_senha');
        const aviso = document.getElementById('senha-aviso');

        function conferirSenhas() {
            if (!confirmar.value) {
                aviso.textContent = '';
                confirmar.setCustomValidity('');
                return;
            }
            const iguais = senha.value === confirmar.value;
            aviso.textContent = iguais ? 'As senhas coincidem.' : 'As senhas não coincidem.';
            aviso.classList.toggle('senha-ok', iguais);
            aviso.classList.toggle('senha-erro', !iguais);
            confirmar.setCustomValidity(iguais ? '' : 'As senhas precisam ser iguais.');
        }
        senha.addEventListener('input', conferirSenhas);
        confirmar.addEventListener('input', conferirSenhas);
        form.addEventListener('submit', function (event) {
            conferirSenhas();
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    </script>
</body>
</html>
