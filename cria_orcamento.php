<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'conn.php';

// Variáveis iniciais
$servicoSelecionado = "";
$clienteSelecionado = "";
$valorServico = "";
$mensagem = "";
$tipoMensagem = "sucesso"; // 'sucesso' ou 'erro'

// Processa o formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $servicoSelecionado = $_POST['servicos'] ?? "";
    $clienteSelecionado = $_POST['cliente'] ?? "";

    // Se o botão "Consultar Preço" foi clicado
    if (isset($_POST['consultar'])) {
        if (!empty($servicoSelecionado)) {
            $sqlValor = "SELECT custo_estimado FROM servicos WHERE id_servico = ?";
            if ($stmt = mysqli_prepare($conn, $sqlValor)) {
                mysqli_stmt_bind_param($stmt, "i", $servicoSelecionado);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);

                if ($row = mysqli_fetch_assoc($resultado)) {
                    $valorServico = $row['custo_estimado'];
                    $mensagem = "Preço do serviço consultado com sucesso!";
                    $tipoMensagem = "sucesso";
                } else {
                    $valorServico = "0.00";
                    $mensagem = "Serviço não encontrado!";
                    $tipoMensagem = "erro";
                }

                mysqli_stmt_close($stmt);
            }
        }
    }

    // Se o botão "Cadastrar Orçamento" foi clicado
    if (isset($_POST['cadastrar'])) {
        if (!empty($clienteSelecionado) && !empty($servicoSelecionado)) {
            $sqlInsert = "INSERT INTO orcamentos (id_cliente, id_servico, data_criacao) VALUES (?, ?, NOW())";
            if ($stmtInsert = mysqli_prepare($conn, $sqlInsert)) {
                mysqli_stmt_bind_param($stmtInsert, "ii", $clienteSelecionado, $servicoSelecionado);

                if (mysqli_stmt_execute($stmtInsert)) {
                    $mensagem = "Orçamento cadastrado com sucesso!";
                    $tipoMensagem = "sucesso";
                } else {
                    $mensagem = "Erro ao cadastrar orçamento: " . mysqli_error($conn);
                    $tipoMensagem = "erro";
                }

                mysqli_stmt_close($stmtInsert);
            }
        } else {
            $mensagem = "Selecione cliente e serviço antes de cadastrar!";
            $tipoMensagem = "erro";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços de TI</title>
    <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Roboto',sans-serif; }

    body {
        display:flex;
        justify-content:center;
        align-items:center;
        min-height:100vh;
        background-color:#f5f5f5;
        color: rgb(31,84,124);
    }

    .form-container {
        background-color:#fff;
        padding:40px 30px;
        border-radius:10px;
        box-shadow:0 10px 25px rgba(31,84,124,0.1);
        width:100%;
        max-width:500px;
        text-align:center;
    }

    h2 {
        color: rgb(31,84,124);
        margin-bottom:25px;
        font-size:1.8rem;
    }

    label {
        display:block;
        margin-bottom:5px;
        font-weight:500;
        text-align:left;
    }

    select, input[type="text"] {
        width:100%;
        padding:12px 15px;
        margin-bottom:20px;
        border:1px solid rgba(31,84,124,0.3);
        border-radius:5px;
        font-size:1rem;
        transition:0.3s ease;
    }

    select:focus, input[type="text"]:focus {
        border-color: rgb(31,84,124);
        outline:none;
        box-shadow:0 0 5px rgba(31,84,124,0.3);
    }

    .btn-voltar {
        display:inline-block;
        margin-bottom:20px;
        padding:12px;
        background-color:rgba(31,84,124,0.2);
        color:rgb(31,84,124);
        text-decoration:none;
        border-radius:5px;
        width:100%;
        text-align:center;
        font-weight:500;
        cursor:pointer;
    }

    .btn-voltar:hover {
        background-color:rgba(31,84,124,0.3);
    }

    .mensagem {
        margin-bottom:15px;
        padding:10px;
        border-radius:5px;
        font-weight:500;
    }

    .mensagem.sucesso {
        background-color:rgba(0,200,0,0.1);
        color:green;
    }

    .mensagem.erro {
        background-color:rgba(255,0,0,0.1);
        color:red;
    }

    .btn-group {
        display:flex;
        gap:10px;
        justify-content:space-between;
    }

    .btn-group button {
        width:48%;
    }

    button[type="submit"] {
        background-color: rgb(31,84,124);
        color:#fff;
        border:none;
        border-radius:5px;
        font-size:1rem;
        font-weight:500;
        cursor:pointer;
        transition:0.3s ease;
        padding:12px;
    }

    button[type="submit"]:hover {
        background-color:rgba(31,84,124,0.8);
    }

    @media (max-width:480px) {
        .form-container { padding:30px 20px; }
        h2 { font-size:1.5rem; }
        .btn-group { flex-direction:column; }
        .btn-group button { width:100%; }
    }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Solicitar Serviço</h2>

    <?php if ($mensagem): ?>
        <div class="mensagem <?= $tipoMensagem ?>"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <a class="btn-voltar" href="main.php">⬅ Voltar</a>

    <form method="POST" action="cria_orcamento.php">
        <label for="cliente">Selecione o Cliente:</label>
        <select name="cliente" id="cliente" required>
            <option value="">-- Escolha um cliente --</option>
            <?php
            $queryClientes = "SELECT id_cliente, nome FROM clientes ORDER BY nome ASC";
            $resultClientes = mysqli_query($conn, $queryClientes);

            if ($resultClientes && mysqli_num_rows($resultClientes) > 0) {
                while ($row = mysqli_fetch_assoc($resultClientes)) {
                    $selectedCliente = ($clienteSelecionado == $row['id_cliente']) ? 'selected' : '';
                    echo "<option value='{$row['id_cliente']}' {$selectedCliente}>" . htmlspecialchars($row['nome']) . "</option>";
                }
            } else {
                echo "<option disabled>Nenhum cliente encontrado</option>";
            }
            ?>
        </select>

        <label for="servicos">Selecione o Serviço:</label>
        <select name="servicos" id="servicos" required>
            <option value="">-- Escolha um serviço --</option>
            <?php
            $queryServicos = "SELECT id_servico, descricao FROM servicos ORDER BY descricao ASC";
            $resultServicos = mysqli_query($conn, $queryServicos);

            if ($resultServicos && mysqli_num_rows($resultServicos) > 0) {
                while ($row = mysqli_fetch_assoc($resultServicos)) {
                    $selectedServico = ($servicoSelecionado == $row['id_servico']) ? 'selected' : '';
                    echo "<option value='{$row['id_servico']}' {$selectedServico}>" . htmlspecialchars($row['descricao']) . "</option>";
                }
            } else {
                echo "<option disabled>Nenhum serviço encontrado</option>";
            }
            ?>
        </select>

        <label for="valor">Valor do Orçamento (R$):</label>
        <input type="text" id="valor" name="valor" readonly
            value="<?= $valorServico !== '' ? 'R$ ' . number_format($valorServico, 2, ',', '.') : '' ?>">

        <div class="btn-group">
            <button type="submit" name="consultar">Consultar Preço</button>
            <button type="submit" name="cadastrar">Cadastrar Orçamento</button>
        </div>
    </form>
</div>
</body>
</html>
