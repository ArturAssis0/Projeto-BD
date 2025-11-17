<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conn.php';

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Dados do novo funcionário
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $cargo = mysqli_real_escape_string($conn, $_POST['cargo']);
    $senha_novo = mysqli_real_escape_string($conn, $_POST['senha']);

    // Senha do gerente que autoriza
    $senha_gerente = mysqli_real_escape_string($conn, $_POST['senha_gerente']);

    // Verifica se existe algum gerente com essa senha
    $sql_gerente = "
        SELECT id_funcionario 
        FROM funcionarios
        WHERE LOWER(cargo) = 'gerente' AND senha = '$senha_gerente'
        LIMIT 1
    ";

    $resultado = mysqli_query($conn, $sql_gerente);

    if (!$resultado) {
        $mensagem = "Erro ao verificar a senha do gerente: " . mysqli_error($conn);
        $tipo_mensagem = "erro";
    } elseif (mysqli_num_rows($resultado) === 0) {
        // Senha do gerente incorreta
        $mensagem = "Senha do gerente incorreta!";
        $tipo_mensagem = "erro";
    } else {
        // Campos obrigatórios
        if (!empty($nome) && !empty($email) && !empty($cargo) && !empty($senha_novo)) {
            
            // Insere novo funcionário
            $sql_insert = "
                INSERT INTO funcionarios (nome, usuario, cargo, senha)
                VALUES ('$nome', '$email', '$cargo', '$senha_novo')
            ";

            $executar = mysqli_query($conn, $sql_insert);

            if ($executar) {
                $mensagem = "Funcionário cadastrado com sucesso!";
                $tipo_mensagem = "sucesso";
            } else {
                $mensagem = "Erro ao cadastrar funcionário: " . mysqli_error($conn);
                $tipo_mensagem = "erro";
            }

        } else {
            $mensagem = "Por favor, preencha todos os campos.";
            $tipo_mensagem = "erro";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Funcionários</title>
<style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;}
    body{display:flex;justify-content:center;align-items:center;min-height:100vh;background:#f5f5f5;color:#1f547c;}
    .container{background:#fff;padding:40px 30px;border-radius:10px;width:100%;max-width:400px;box-shadow:0 10px 25px rgba(31,84,124,0.15);text-align:center;}
    h2{margin-bottom:20px;font-size:1.8rem;}
    .input-group{margin-bottom:20px;text-align:left;}
    label{display:block;margin-bottom:5px;font-weight:500;}
    input{width:100%;padding:12px 15px;border:1px solid rgba(31,84,124,0.3);border-radius:5px;font-size:1rem;transition:0.3s;}
    input:focus{border-color:#1f547c;box-shadow:0 0 5px rgba(31,84,124,0.3);outline:none;}
    button{width:100%;padding:12px;background:#1f547c;color:#fff;border:none;border-radius:5px;font-size:1rem;font-weight:500;cursor:pointer;transition:0.3s;margin-top:10px;}
    button:hover{background:rgba(31,84,124,0.8);}
    .btn-voltar{width:100%;padding:12px;background:rgba(31,84,124,0.2);color:#1f547c;margin-bottom:20px;border:none;border-radius:5px;font-weight:500;cursor:pointer;transition:0.3s;}
    .btn-voltar:hover{background:rgba(31,84,124,0.3);}
    .mensagem{padding:10px;border-radius:5px;margin-bottom:15px;font-weight:500;}
    .sucesso{background:rgba(0,200,0,0.1);color:green;}
    .erro{background:rgba(255,0,0,0.1);color:red;}
    @media(max-width:480px){.container{padding:30px 20px;}h2{font-size:1.5rem;}}
</style>
</head>
<body>
<div class="container">
    <h2>Cadastro de Funcionários</h2>

    <!-- Botão de voltar -->
    <button class="btn-voltar" onclick="window.location.href='main.php'">⬅ Voltar</button>

    <?php if($mensagem): ?>
        <p class="mensagem <?= $tipo_mensagem ?>"><?= $mensagem ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <div class="input-group">
            <label>Nome</label>
            <input type="text" name="nome" required>
        </div>
        <div class="input-group">
            <label>Usuario</label>
            <input type="email" name="email" required>
        </div>
        <div class="input-group">
            <label>Cargo</label>
            <input type="text" name="cargo" required>
        </div>
        <div class="input-group">
            <label>Senha do Funcionário</label>
            <input type="password" name="senha" required>
        </div>
        <div class="input-group">
            <label>Senha de Administrador</label>
            <input type="password" name="senha_gerente" required>
        </div>
        <button type="submit">Cadastrar Funcionário</button>
    </form>
</div>
</body>
</html>
