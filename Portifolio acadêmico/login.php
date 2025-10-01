<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Portfólio Acadêmico</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #198754);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-card {
      max-width: 400px;
      width: 100%;
      border-radius: 15px;
      padding: 30px;
      background: #fff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .login-card h3 {
      font-weight: bold;
    }
  </style>
</head>
<body>
  
  <div class="login-card text-center">
    <h3 class="mb-4">Login</h3>
    <form method="post" action="addInfo.php">
      <div class="mb-3 text-start">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="login" placeholder="Digite seu email">
      </div>
      <div class="mb-3 text-start">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" class="form-control" id="senha" name="pass" placeholder="Digite sua senha">
      </div>
      <button type="submit" class="btn btn-primary w-100">Entrar</button>
      <?php 
        if(isset($_GET['erro']) && $_GET['erro'] == 1)
        {
      ?>
        <p class="text-warning">Credenciais incorretas</p>
      <?php 
        }
      ?>
    </form>
    <div class="mt-3">
      <a class="text-decoration-none">Esqueceu a senha?</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
