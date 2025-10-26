<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/registrar.css">
    <title>Formulário</title>
</head>

<body>
    <div class="container-form">
        <h1>Login</h1>

        <form method="post" action="">

            <input type="hidden" value="" name="id" id="id">

            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" id="email" name="email" placeholder="" value="" required>
                <label for="email">Email</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="text" id="senha" name="senha" placeholder="" required>
                <label for="senha">Senha</label>
            </div>

            <button class="btn-form" type="submit">
                <i class="fas fa-sign-in-alt"></i>
                <span>Entrar</span>
            </button>

            <hr>

            <a class="link-form" href="/signup">Não tem um cadastro? Clique aqui</a>
        </form>
    </div>

    <script src="/assets/js/alerta.js"></script>
</body>

</html>