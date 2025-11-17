<?php
require 'conn.php';

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = mysqli_real_escape_string($conn, $_POST['input--nome']);
    $email = mysqli_real_escape_string($conn, $_POST['input--email']);
    $tel = mysqli_real_escape_string($conn, $_POST['input--tel']);

    if (!empty($nome) && !empty($email) && !empty($tel)) {
        $inserir = "INSERT INTO clientes(nome, email, telefone) VALUES ('$nome', '$email', '$tel')";
        $executar = mysqli_query($conn, $inserir);

        if ($executar) {
            $mensagem = "Cliente cadastrado com sucesso!";
            $tipo_mensagem = "sucesso";
        } else {
            $mensagem = "Erro ao cadastrar cliente: " . mysqli_error($conn);
            $tipo_mensagem = "erro";
        }
    } else {
        $mensagem = "Por favor, preencha todos os campos.";
        $tipo_mensagem = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cadastro de Clientes</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Reset e estilo geral */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: #f5f5f5;
      color: rgb(31,84,124);
    }

    .login-container {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(31,84,124,0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      color: rgb(31,84,124);
      margin-bottom: 20px;
      font-size: 1.8rem;
    }

    .input-group { margin-bottom: 20px; text-align: left; }
    .input-group label { display: block; margin-bottom: 5px; font-weight: 500; }
    .input-group input {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid rgba(31,84,124,0.3);
      border-radius: 5px;
      font-size: 1rem;
      transition: 0.3s ease;
    }
    .input-group input:focus {
      border-color: rgb(31,84,124);
      outline: none;
      box-shadow: 0 0 5px rgba(31,84,124,0.3);
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: rgb(31,84,124);
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: 0.3s ease;
      margin-top: 10px;
    }
    button:hover { background-color: rgba(31,84,124,0.8); }

    .btn-voltar {
      width: 100%;
      background-color: rgba(31,84,124,0.2);
      color: rgb(31,84,124);
      margin-bottom: 20px;
    }
      
          .btn-voltar a {
      text-decoration: none;
      color: rgb(31,84,124);
    }
      
    .btn-voltar:hover { background-color: rgba(31,84,124,0.3); }

    .mensagem {
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 5px;
      font-weight: 500;
    }
    .sucesso { background-color: rgba(0,200,0,0.1); color: green; }
    .erro { background-color: rgba(255,0,0,0.1); color: red; }

    @media (max-width: 480px) {
      .login-container { padding: 30px 20px; }
      h2 { font-size: 1.5rem; }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Cadastro de Clientes</h2>
      <button class="btn-voltar"><a href="main.php">⬅ Voltar</a></button>

    <?php if($mensagem): ?>
      <p class="mensagem <?php echo $tipo_mensagem; ?>"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <form action="" method="post">
      <div class="input-group">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="input--nome" required />
      </div>

      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="usuario" name="input--email" required />
      </div>  

      <div class="input-group">
        <label for="tel">Telefone</label>
        <input type="text" id="tel" name="input--tel" required />
      </div>

      <button type="submit">Cadastrar</button>
    </form>
  </div>
</body>
</html>
