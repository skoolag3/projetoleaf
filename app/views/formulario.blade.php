<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/formulario.css">
    <title>Formulário</title>
</head>

<body>
    <div class="container-form">
        <h1>Novo Usuário / Atualizar</h1>
        <form method="post" action="/usuarios">
            <!-- id oculto para edição -->
            <input type="hidden" name="id" id="id" value="{{ $usuario['id'] ?? '' }}">

            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" id="nome" name="nome" placeholder="" value="{{ $usuario['nome'] ?? '' }}" required>
                <label for="nome">Nome</label>
            </div>

            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" id="usuario" name="usuario" placeholder="" value="{{ $usuario['usuario'] ?? '' }}" required>
                <label for="usuario">Usuário</label>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" id="email" name="email" placeholder="" value="{{ $usuario['email'] ?? '' }}" required>
                <label for="email">Email</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="senha" name="senha" placeholder="" required>
                <label for="senha">Senha</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="confirmarSenha" name="confirmarSenha" placeholder="" required>
                <label for="confirmarSenha">Confirmar Senha</label>
            </div>

            <button class="btn-form" type="submit">
                <i class="fas fa-save"></i>
                <span>Salvar</span>
            </button>
        </form>
    </div>

    <script src="/assets/js/alerta.js"></script>
</body>

</html>
