<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/listagem.css">
  <link rel="stylesheet" href="/assets/css/alerta.css">
  <title>Listagem</title>
</head>

<body>
    <div class="mensagem">
      <h3>
        MENSAGEM DE AVISO!
      </h3>
    </div>

      <div class="tabela-container">

        <div class="tabela-header">
          <h1>Lista de Usuários</h1>
          <a class="btn-adicionar" href="/form">
              <i class="fas fa-user-plus"></i>
              <span>Novo Usuário</span>
          </a>
        </div>

        <div class="input-group">
          <input type="text" id="nome" name="nome" placeholder="">
          <label for="nome">Pesquisar por nome</label>
          <i class="fas fa-search search-icon"></i>
        </div>
        
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>NOME</th>
                  <th>EMAIL</th>
                  <th>AÇÕES</th>
                </tr>
              </thead>
              <tbody>
                  <tr>
                    <td>
                      1
                    </td>
                    <td>
                      joaquim
                    </td>
                    <td>
                      joaquim@gmail.com
                    </td>
                    <td>
                      <a href="" class="btn-editar">
                        <i class="fas fa-edit"></i>
                        <span>Editar</span>
                      </a>
                      <a href="" class="btn-excluir">
                        <i class="fas fa-trash-alt"></i>
                        <span>Excluir</span>
                      </a>
                    </td>
                  </tr>
              </tbody>
            </table>
      </div>
      <script src="/assets/js/menu.js"></script>
      <script src="/assets/js/alerta.js"></script>
</body>

</html>