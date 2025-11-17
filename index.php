<?php
session_start();
require 'conn.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = mysqli_real_escape_string($conn, $_POST['usuario']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);

    $query = "SELECT * FROM funcionarios WHERE usuario = '$usuario' LIMIT 1";
    $comando = mysqli_query($conn, $query);

    if (!$comando) {
        die("Erro na query: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($comando) > 0) {
        $row = mysqli_fetch_assoc($comando);

        // Aqui você pode usar password_hash/password_verify se estiver usando hash
        if ($senha === $row['senha']) {  
            $_SESSION['usuario'] = $usuario;
            header("Location: main.php");
            exit;
        } else {
            $erro = "Usuário ou senha incorreto!";
        }
    } else {
        $erro = "Usuário ou senha incorreto!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistema de Gerenciamento de TI - Login</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }

    body {
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: #f5f5f5;
        color: rgb(31,84,124);
    }

    /* Título principal da página */
    .page-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .page-title h1 {
        color: rgb(31,84,124);
        font-size: 2rem;
        font-weight: 600;
    }

    /* Container do login */
    .login-container {
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(31,84,124,0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    /* Título do formulário */
    .login-container h2 {
        color: rgb(31,84,124);
        margin-bottom: 30px;
        font-size: 1.8rem;
    }

    /* Input groups */
    .input-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .input-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
    }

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

    /* Botão */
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
    }

    button:hover {
        background-color: rgba(31,84,124,0.8);
    }

    /* Link de registro */
    .register {
        margin-top: 15px;
        font-size: 0.9rem;
    }

    .register a {
        color: rgb(31,84,124);
        font-weight: 500;
        text-decoration: none;
    }

    .register a:hover {
        text-decoration: underline;
    }

      .mensagem {
          position: absolute;
          left: 10%;
          top: 10%;
      }
      
    /* Responsivo */
    @media (max-width: 480px) {
        .login-container { padding: 30px 20px; }
        .login-container h2 { font-size: 1.5rem; }
        .page-title h1 { font-size: 1.5rem; }
    }
  </style>
</head>
<body>

    <div class="page-title">
        <h1>Sistema de Gerenciamento de TI</h1>
    </div>

    <div class="mensagem">
    <div>Mensagem pra teste: <br> Usuario adiministrador: adm123</div>
    <div>Senha adiministrador: adm123</div>
    </div>
    <div class="login-container">
        <h2>Login</h2>
        <?php if($erro): ?>
            <p style="color:red; margin-bottom:15px;"><?php echo $erro; ?></p>
        <?php endif; ?>
        <form action="index.php" method="post">
          <div class="input-group">
            <label for="email">Usuario</label>
            <input type="text" id="email" name="usuario" required />
          </div>
          <div class="input-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required />
          </div>
          <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
