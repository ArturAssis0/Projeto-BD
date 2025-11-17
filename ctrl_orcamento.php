<?php
require 'conn.php';
mysqli_set_charset($conn, "utf8mb4");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Consulta que junta clientes, serviços e orçamentos
$sql = "
SELECT 
    c.nome AS cliente,
    s.descricao AS servico,
    s.custo_estimado AS valor,
    o.data_criacao AS data
FROM orcamentos o
INNER JOIN clientes c ON o.id_cliente = c.id_cliente
INNER JOIN servicos s ON o.id_servico = s.id_servico
ORDER BY c.nome ASC, o.data_criacao DESC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lista de Orçamentos por Cliente</title>
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Roboto',sans-serif;}
body {background:#f5f5f5;color:#1f547c;display:flex;justify-content:center;align-items:flex-start;min-height:100vh;padding:20px;}
.container {background:#fff;padding:30px 25px;border-radius:10px;box-shadow:0 10px 25px rgba(31,84,124,0.1);width:100%;max-width:900px;}
h1 {text-align:center;color:#1f547c;margin-bottom:20px;}
.btn-voltar {display:inline-block;margin-bottom:20px;padding:10px 15px;background-color:rgba(31,84,124,0.2);color:#1f547c;text-decoration:none;border-radius:5px;font-weight:500;cursor:pointer;transition:0.3s;}
.btn-voltar:hover {background-color:rgba(31,84,124,0.3);}
table {width:100%;border-collapse:collapse;margin-top:10px;}
table thead {background-color:#1f547c;color:#fff;}
table th, table td {padding:12px 15px;text-align:left;border-bottom:1px solid rgba(31,84,124,0.2);font-size:0.95rem;}
table tbody tr:nth-child(even) {background-color: rgba(31,84,124,0.05);}
table tbody tr:hover {background-color: rgba(31,84,124,0.1);}
table tbody td[colspan="4"] {text-align:center;font-style:italic;color: rgba(31,84,124,0.7);}
.input-pesquisa {margin-bottom:15px;width:100%;padding:10px;border:1px solid rgba(31,84,124,0.3);border-radius:5px;font-size:1rem;}
@media (max-width:768px) {table th, table td {padding:10px;font-size:0.9rem;}}
@media (max-width:480px) {.container{padding:20px 15px;}table th, table td {padding:8px;font-size:0.85rem;}h1{font-size:1.4rem;}}
</style>
</head>
<body>
<div class="container">
    <button class="btn-voltar"><a href="main.php">⬅ Voltar</a></button>
    <h1>Orçamentos por Cliente</h1>

    <!-- Barra de pesquisa -->
    <input type="text" id="filtro" class="input-pesquisa" placeholder="Pesquisar cliente ou serviço...">

    <table id="tabela-orcamentos">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Serviço</th>
                <th>Valor</th>
                <th>Data de Criação</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['cliente']) ?></td>
                        <td><?= htmlspecialchars($row['servico']) ?></td>
                        <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
                        <td><?= $row['data'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Nenhum orçamento encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
// Filtro em tempo real
document.getElementById('filtro').addEventListener('input', function() {
    const termo = this.value.toLowerCase();
    const linhas = document.querySelectorAll('#tabela-orcamentos tbody tr');

    linhas.forEach(linha => {
        const cliente = linha.cells[0].textContent.toLowerCase();
        const servico = linha.cells[1].textContent.toLowerCase();

        if (cliente.includes(termo) || servico.includes(termo)) {
            linha.style.display = '';
        } else {
            linha.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
