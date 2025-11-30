<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
include 'header.php';
include 'conexao.php';

// Consulta os dados da tabela microsoft vinculada ao usuário logado
$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT * FROM microsoft WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$dados_microsoft = $result->fetch_all(MYSQLI_ASSOC);
?>

<!-- SECTION 1: Boas-vindas + Acessos Rápidos -->
<section class="pt-20 pb-6 px-4 bg-white dark:bg-gray-900 text-gray-800 dark:text-white">
  <div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 text-center">
      <h1 class="text-3xl font-extrabold text-blue-700 dark:text-yellow-400 mb-3">
        Olá, <?= htmlspecialchars($_SESSION['nome_completo']) ?> 👋
      </h1>

      <p class="text-base text-gray-600 dark:text-gray-300 mb-5 leading-relaxed max-w-md mx-auto">
        Seja bem-vindo ao seu painel de controle.<br>
        Escolha uma das opções ao lado para começar!
      </p>

      <div class="inline-flex space-x-3">
        <!-- Botão Voltar -->
        <a href="painel.php"
           class="flex items-center space-x-1 bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1.5 rounded-md shadow-sm transition">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span>Voltar</span>
        </a>

        <!-- Botão Sair -->
        <a href="logout.php"
           class="flex items-center space-x-1 bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-1.5 rounded-md shadow-sm transition">
          <i data-lucide="log-out" class="w-4 h-4"></i>
          <span>Sair</span>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- SECTION 2: Painéis Exclusivos -->
<section id="Paineis" class="py-10 px-6 bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-white">
  <div class="max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-blue-600 dark:text-yellow-400">Painel Microsoft</h2>

    <!-- Campo de pesquisa -->
    <div class="mb-4">
      <input
        type="text"
        id="filtroLicenca"
        onkeyup="filterTable(0, this.value)"
        placeholder="Pesquisar por nome da licença..."
        class="w-full md:w-1/3 px-3 py-2 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white"
      />
    </div>
<div class="flex justify-end mb-4">
  <button onclick="baixarXLSX()"
    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Baixar Excel
  </button>
</div>

    <?php if (empty($dados_microsoft)): ?>
      <p class="text-gray-600 dark:text-gray-300">Nenhum dado encontrado para este usuário.</p>
    <?php else: ?>
      <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
        <table class="min-w-full text-sm">
          <thead>
            <tr>
              <th class="px-4 py-2">Nome da Licença</th>
              <th class="px-4 py-2">Licenças</th>
              <th class="px-4 py-2">Chave de Ativação</th>
              <th class="px-4 py-2">Chave Secundária</th>
              <th class="px-4 py-2">Unidades</th>
              <th class="px-4 py-2">OBS</th>
              <th class="px-4 py-2">Funcionalidades</th>
              <th class="px-4 py-2">Como Ativar</th>
            </tr>
          </thead>

          <tbody id="tabelaMicrosoft">
            <?php foreach ($dados_microsoft as $row): ?>
              <tr class="border-t border-gray-300 dark:border-gray-600 hover:bg-blue-50 dark:hover:bg-gray-700">
                <td class="p-3"><?= htmlspecialchars($row['nome_licenca']) ?></td>
                <td class="p-3"><?= htmlspecialchars($row['licencas'] ?? '') ?></td>
                <td class="p-3"><?= htmlspecialchars($row['chave_ativacao']) ?></td>
                <td class="p-3"><?= htmlspecialchars($row['chave_secundaria']) ?></td>
                <td class="p-3"><?= htmlspecialchars($row['unidades']) ?></td>
                <td class="p-3 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($row['obs'] ?? '')) ?></td>
                <td class="p-3 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($row['funcionalidades'])) ?></td>
                <td class="p-3 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($row['como_ativar'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
  lucide.createIcons();

  function filterTable(coluna, valor) {
    const linhas = document.querySelectorAll("#tabelaMicrosoft tr");
    linhas.forEach(tr => {
      const celula = tr.children[coluna];
      if (!celula) return;
      const texto = celula.textContent.toLowerCase();
      tr.style.display = texto.includes(valor.toLowerCase()) ? "" : "none";
    });
  }
</script>
<script>
  function baixarXLSX() {
    const tabela = document.querySelector("table");
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.table_to_sheet(tabela);

    XLSX.utils.book_append_sheet(wb, ws, "Microsoft");
    XLSX.writeFile(wb, "painel-microsoft.xlsx");
  }
</script>

<?php include 'footer.php'; ?>
