<?php 
    $login = $_POST['login'];
    $pass = $_POST['pass'];

    if(!($login === "william@gmail.com" && $pass === "1234"))
    {
        header("Location: login.php?erro=1");
    }
    else{
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulários - Portfólio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #198754);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 30px;
    }
    .form-card {
      max-width: 800px;
      width: 100%;
      border-radius: 15px;
      padding: 30px;
      background: #fff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      margin-bottom: 30px;
    }
    .form-card h3 {
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Formulário 1: Adicionar Projeto -->
  <div class="form-card">
    <h3 class="text-center mb-4">Adicionar Projeto</h3>
    <form action="adicionar.php" method="get">
      <div class="mb-3">
        <label for="tituloProjeto" class="form-label">Título do Projeto</label>
        <input type="text" name="titulo" class="form-control" id="tituloProjeto" placeholder="Ex: StockMaster">
      </div>
      <div class="mb-3">
        <label for="descricaoProjeto" class="form-label">Descrição</label>
        <textarea class="form-control" name="descricao"  id="descricaoProjeto" rows="3" placeholder="Breve descrição do projeto"></textarea>
      </div>
      <div class="mb-3">
        <label for="linkProjeto" class="form-label">Link ou Arquivo</label>
        <input type="text" name="link" class="form-control" id="linkProjeto" placeholder="Ex: https://meuprojeto.com ou Downloads/arquivo.apk">
      </div>
      <button type="submit" class="btn btn-primary w-100" value="projeto" name="projeto">Salvar Projeto</button>
    </form>
  </div>

  <!-- Formulário 2: Adicionar Habilidade -->
  <div class="form-card">
    <h3 class="text-center mb-4">Adicionar Competência</h3>
    <form action="adicionar.php" method="get">
      <div class="mb-3">
        <label for="nomeHabilidade" class="form-label">Nome da Habilidade</label>
        <input type="text" class="form-control" id="nomeHabilidade" name="nome" placeholder="Ex: Programação">
      </div>
      <div class="mb-3">
        <label for="iconHabilidade" class="form-label">Icon</label>
        <input type="text" class="form-control" name="icon" id="iconHabilidade" placeholder="Ex: fa-solid fa-upload">
      </div>
      <div class="mb-3">
        <label for="iconDescricao" class="form-label">Descrição</label>
        <input type="text" class="form-control" name="descricao" id="iconDescricao" placeholder="habilidade de programar em C++, JS">
      </div>
      <button type="submit" name="habilidade" value="habilidade" class="btn btn-success w-100">Salvar Habilidade</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
