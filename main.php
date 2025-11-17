<?php
// Ativa exibição de erros para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'conn.php';

// Consulta orçamentos (mantida conforme seu código)
$sql = "
SELECT 
    o.id_orcamento,
    s.descricao,
    s.custo_estimado,
    s.status,
    c.nome,
    o.data_criacao
FROM orcamentos o
INNER JOIN servicos s ON o.id_servico = s.id_servico
INNER JOIN clientes c ON o.id_cliente = c.id_cliente
ORDER BY o.data_criacao DESC
LIMIT 25
";

$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Erro na consulta: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Os TI do Riacho — Relatório de Orçamentos</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Cor principal como variável e pequena tipografia -->
  <style>
    :root { --cor-principal: rgb(31,84,124); }
    .bg-principal { background-color: var(--cor-principal); }
    .text-principal { color: var(--cor-principal); }
    body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
    /* pequenos ajustes para badges (quando usados por classes tailwind dinâmicas) */
    .badge {
      @apply inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold;
    }
  </style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 flex flex-col">

  <!-- Header (mantive links originais) -->
  <header class="bg-principal text-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center">
          <!-- Logo simplificado -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17h4.5M4 6h16v9H4V6zM2 18h20v2H2v-2z"/>
        </svg>
        </div>
        <div>
          <h1 class="text-xl font-semibold tracking-tight">Os TI do Riacho</h1>
          <p class="text-sm opacity-80">Painel de orçamentos</p>
        </div>
      </div>

      <nav class="hidden md:flex gap-6 items-center text-sm">
        <a class="hover:underline hover:text-gray-100" href="cad_clientes.php">Cadastro Clientes</a>
        <a class="hover:underline hover:text-gray-100" href="cad_servicos.php">Cadastro Serviços</a>
        <a class="hover:underline hover:text-gray-100" href="cria_orcamento.php">Cadastrar Orçamento</a>
        <a class="hover:underline hover:text-gray-100" href="cad_funcionarios.php">Cadastro Funcionários</a>
        <a class="hover:underline hover:text-gray-100" href="ctrl_orcamento.php">Controle Geral</a>
      </nav>

      <!-- Mobile menu button -->
      <div class="md:hidden">
        <button id="btn-menu" aria-expanded="false" class="p-2 rounded-md hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </div>
    </div>

    <!-- Mobile nav (hidden by default) -->
    <div id="mobile-nav" class="md:hidden bg-principal/95 text-white px-6 pb-4 hidden">
      <div class="flex flex-col gap-3">
        <a class="py-2" href="cad_clientes.php">Cadastro Clientes</a>
        <a class="py-2" href="cad_servicos.php">Cadastro Serviços</a>
        <a class="py-2" href="cria_orcamento.php">Orçamentos</a>
        <a class="py-2" href="cad_funcionarios.php">Cadastro Funcionários</a>
        <a class="py-2" href="ctrl_orcamento.php">Controle</a>
      </div>
    </div>
  </header>

  <!-- Main content -->
  <main class="flex-1">
    <div class="max-w-7xl mx-auto px-6 py-10">

      <!-- Top controls: title + search + actions -->
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
          <h2 class="text-2xl font-bold text-gray-900">Relatório de Orçamentos</h2>
          <p class="text-sm text-gray-500 mt-1">Últimos 25 orçamentos</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
          <div class="relative">
            <label for="search" class="sr-only">Pesquisar</label>
            <input id="search" type="text" placeholder="Pesquisar por serviço ou cliente..." 
                   class="w-72 sm:w-96 px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-principal" />
            <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z"/></svg>
            </div>
          </div>

          <div class="flex gap-2">
            <button id="btn-export" class="inline-flex items-center gap-2 px-4 py-2 bg-white border rounded-md shadow-sm text-sm hover:bg-gray-50">
              <svg class="w-4 h-4 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M19 12l-7 7-7-7"/></svg>
              Exportar CSV
            </button>
            <a href="cria_orcamento.php" class="inline-flex items-center gap-2 px-4 py-2 bg-principal text-white rounded-md shadow hover:bg-opacity-90 text-sm">
              Novo Orçamento
            </a>
          </div>
        </div>
      </div>

      <!-- Table card -->
      <div class="bg-white rounded-2xl shadow border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table id="data-table" class="min-w-full text-sm">
            <thead class="bg-principal text-white text-xs uppercase tracking-wider">
              <tr>
                <th data-col="descricao" class="px-6 py-3 text-left cursor-pointer">Serviço <span class="ml-2 opacity-70">⇅</span></th>
                <th data-col="nome" class="px-6 py-3 text-left cursor-pointer">Cliente <span class="ml-2 opacity-70">⇅</span></th>
                <th data-col="custo_estimado" class="px-6 py-3 text-left cursor-pointer">Valor Estimado <span class="ml-2 opacity-70">⇅</span></th>
                <th data-col="data_criacao" class="px-6 py-3 text-left cursor-pointer">Data do Orçamento <span class="ml-2 opacity-70">⇅</span></th>
                <th class="px-6 py-3 text-left">Status</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 bg-white">
              <?php
              // Garante que resultados exibidos são do SELECT que definimos inicialmente
              if ($result && mysqli_num_rows($result) > 0) {
                  // Para export CSV vamos armazenar os dados em JS-friendly array (criamos também um array PHP temporário)
                  $rows_for_export = [];
                  while ($row = mysqli_fetch_assoc($result)) {

                      // Normaliza status: lower, trim, remove acentos (iconv)
                      $status_raw = $row['status'] ?? '';
                      $status_norm = mb_strtolower(trim($status_raw), 'UTF-8');
                      $status_ascii = @iconv('UTF-8', 'ASCII//TRANSLIT', $status_norm);
                      if ($status_ascii === false) $status_ascii = $status_norm;

                      // Decide badge e texto padrão
                      if (strpos($status_ascii, 'concl') !== false) {
                        $badge_text = 'Concluído';
                        $badge_classes = 'bg-green-50 text-green-800 border border-green-200';
                      } elseif (strpos($status_ascii, 'exec') !== false) {
                        $badge_text = 'Em Execução';
                        $badge_classes = 'bg-yellow-50 text-yellow-800 border border-yellow-200';
                      } elseif (strpos($status_ascii, 'pend') !== false) {
                        $badge_text = 'Pendente';
                        $badge_classes = 'bg-red-50 text-red-800 border border-red-200';
                      } else {
                        $badge_text = ucfirst($status_raw ?: 'Indefinido');
                        $badge_classes = 'bg-gray-50 text-gray-800 border border-gray-200';
                      }

                      // Prepara valores formatados
                      $descricao = htmlspecialchars($row['descricao']);
                      $nome = htmlspecialchars($row['nome']);
                      $custo = number_format((float)$row['custo_estimado'], 2, ',', '.');
                      // formata data dd/mm/YYYY quando possível
                      $dataCriacao = $row['data_criacao'];
                      $dataFormatada = '';
                      if ($dataCriacao && $dataCriacao !== '0000-00-00') {
                        $dataFormatada = date('d/m/Y', strtotime($dataCriacao));
                      } else {
                        $dataFormatada = $dataCriacao;
                      }

                      // Armazena para exportar
                      $rows_for_export[] = [
                        'descricao' => strip_tags($descricao),
                        'nome' => strip_tags($nome),
                        'custo' => $custo,
                        'data' => $dataFormatada,
                        'status' => $badge_text
                      ];

                      // Saída da linha da tabela
                      echo "<tr class='hover:bg-gray-50 transition'>";
                      echo "<td class='px-6 py-4 font-medium text-gray-900 descricao'>{$descricao}</td>";
                      echo "<td class='px-6 py-4 nome'>{$nome}</td>";
                      echo "<td class='px-6 py-4 custo'>R$ {$custo}</td>";
                      echo "<td class='px-6 py-4 data'>{$dataFormatada}</td>";
                      echo "<td class='px-6 py-4'><span class='badge {$badge_classes}'>{$badge_text}</span></td>";
                      echo "</tr>";
                  }

                  // Imprime array para JS (para export CSV)
                  $json_export = json_encode($rows_for_export, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP);
                  echo "<script>window._rowsExport = {$json_export};</script>";
              } else {
                  echo "<tr><td colspan='5' class='py-8 text-center text-gray-500'>Nenhum orçamento encontrado.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>

  <!-- Footer (mantendo informações originais) -->
  <footer class="bg-principal text-white mt-12">
    <div class="max-w-7xl mx-auto px-6 py-10">
      <div class="flex flex-wrap justify-between gap-8">
        <div>
          <h5 class="font-semibold text-lg mb-2">TI do Riacho</h5>
          <p class="text-sm opacity-90">É os cara do TI</p>
        </div>
        <div>
          <h5 class="font-semibold text-lg mb-2">Contato</h5>
          <p class="text-sm opacity-90">(31) 1234-5678</p>
          <p class="text-sm opacity-90">ostidoriacho@gmail.com</p>
        </div>
        <div>
          <h5 class="font-semibold text-lg mb-2">Redes Sociais</h5>
          <div class="flex gap-4">
            <a href="#" class="hover:scale-110 transition-transform" aria-label="Facebook">
              <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-6 h-6"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7h-2v-3h2v-2.3c0-2 1.2-3.1 3-3.1.9 0 1.8.1 1.8.1v2h-1c-1 0-1.3.6-1.3 1.2V12h2.2l-.3 3h-1.9v7A10 10 0 0 0 22 12z"/></svg>
            </a>
            <a href="#" class="hover:scale-110 transition-transform" aria-label="Instagram">
              <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" class="w-6 h-6"><path d="M12 2.2c3.2 0 3.6 0 4.8.1 1.2.1 2 .3 2.5.6.6.3 1 .7 1.5 1.2.5.5.9 1 1.2 1.5.3.5.5 1.3.6 2.5.1 1.2.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 1.2-.3 2-.6 2.5-.3.6-.7 1-1.2 1.5-.5.5-1 0.9-1.5 1.2-.5.3-1.3.5-2.5.6-1.2.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-1.2-.1-2-.3-2.5-.6-.6-.3-1-.7-1.5-1.2-.5-.5-0.9-1-1.2-1.5-.3-.5-.5-1.3-.6-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8c.1-1.2.3-2 .6-2.5.3-.6.7-1 1.2-1.5.5-.5 1-0.9 1.5-1.2.5-.3 1.3-.5 2.5-.6C8.4 2.2 8.8 2.2 12 2.2z"/></svg>
            </a>
          </div>
        </div>
      </div>
      <hr class="my-6 border-white/30">
      <p class="text-center text-sm opacity-90">&copy; 2025 Os TI do Riacho. Todos os direitos reservados.</p>
    </div>
  </footer>

  <!-- Small JS: mobile menu, search, sort and export CSV -->
  <script>
    // Mobile menu toggle
    document.getElementById('btn-menu').addEventListener('click', function () {
      const nav = document.getElementById('mobile-nav');
      const expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('hidden');
    });

    // Client-side search (filtra por serviço ou cliente)
    const searchInput = document.getElementById('search');
    searchInput.addEventListener('input', function () {
      const q = this.value.trim().toLowerCase();
      const rows = document.querySelectorAll('#data-table tbody tr');
      rows.forEach(row => {
        const descricao = row.querySelector('.descricao')?.textContent.toLowerCase() || '';
        const nome = row.querySelector('.nome')?.textContent.toLowerCase() || '';
        row.style.display = (descricao.includes(q) || nome.includes(q)) ? '' : 'none';
      });
    });

    // Simple client-side CSV export using window._rowsExport (injetado pelo PHP)
    document.getElementById('btn-export').addEventListener('click', function () {
      const rows = window._rowsExport || [];
      if (!rows.length) {
        alert('Nenhum dado para exportar.');
        return;
      }
      const header = ['Descrição', 'Cliente', 'Valor Estimado', 'Data', 'Status'];
      const csv = [
        header.join(';'),
        ...rows.map(r => [r.descricao, r.nome, r.custo, r.data, r.status].map(v => `"${String(v).replace(/"/g, '""')}"`).join(';'))
      ].join('\r\n');

      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'orcamentos_export.csv';
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    });

    // Simple sort: clicking on the header sorts the rows by that column
    document.querySelectorAll('#data-table thead th[data-col]').forEach(th => {
      th.addEventListener('click', () => {
        const col = th.getAttribute('data-col');
        const tbody = document.querySelector('#data-table tbody');
        const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
        // Determine current direction (asc/desc)
        const current = th.getAttribute('data-sort') || 'none';
        const dir = current === 'asc' ? 'desc' : 'asc';
        // Sort
        rows.sort((a, b) => {
          const aText = a.querySelector('.' + col)?.textContent.trim() || '';
          const bText = b.querySelector('.' + col)?.textContent.trim() || '';
          // Try numeric comparison for cost and date
          if (col === 'custo_estimado' || col === 'custo') {
            const toNum = s => Number(s.replace(/[^\d,.-]/g, '').replace(',', '.')) || 0;
            return dir === 'asc' ? toNum(aText) - toNum(bText) : toNum(bText) - toNum(aText);
          }
          if (col === 'data_criacao' || col === 'data') {
            const parseDate = s => {
              // espera dd/mm/YYYY
              const parts = s.split('/');
              if (parts.length === 3) return new Date(parts.reverse().join('-'));
              return new Date(s);
            };
            return dir === 'asc' ? parseDate(aText) - parseDate(bText) : parseDate(bText) - parseDate(aText);
          }
          return dir === 'asc' ? aText.localeCompare(bText) : bText.localeCompare(aText);
        });
        // Re-append in order
        rows.forEach(r => tbody.appendChild(r));
        // Reset data-sort attributes
        document.querySelectorAll('#data-table thead th').forEach(x => x.removeAttribute('data-sort'));
        th.setAttribute('data-sort', dir);
      });
    });
  </script>
</body>
</html>
