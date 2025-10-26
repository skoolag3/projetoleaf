<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/assets/css/index.css">
  <title>Sistema</title>
</head>

<body>
  <div class="container-body">
    <div class="menu-lateral fechado" id="menuLateral">
      <div>
        <button class="btn-menu" id="btn-menu">
          <i class="fas fa-bars"></i>
          <span>Menu</span>
        </button>

        <div class="opcoes-menu">
          <a href="/" target="conteudo">
            <i class="fas fa-home"></i>
            <span>Início</span>
          </a>

          <div class="dropdown">
            <a class="dropdown-toggle">
              <i class="fas fa-list"></i>
              <span>Listagens</span>
              <i id="icon-menu" class=""></i>
            </a>
            <div class="dropdown-menu">
              <a href="/lista" target="conteudo" class="dropdown-item">
                <i class="fas fa-users"></i>
                <span>Usuários</span>
              </a>
            </div>
          </div>

          <a href="/login">
            <i class="fas fa-sign-out-alt"></i>
            <span>Entrar</span>
          </a>
        </div>
      </div>

      <div class="nome-menu">
        <span>J</span>
        <p>Joaquim</p>
      </div>
    </div>

    <div class="container-conteudo">
      <iframe name="conteudo" id="conteudo"  allowtransparency="true"></iframe>
    </div>
  </div>
  <script src="/assets/js/menu.js"></script>
</body>

</html>