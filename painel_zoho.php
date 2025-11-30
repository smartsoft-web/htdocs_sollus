<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
include 'header.php';
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

// Busca dados do usuário logado (usuario, senha, nome_completo)
$stmtUser = $conn->prepare("SELECT usuario, senha, nome_completo FROM usuarios WHERE id = ?");
$stmtUser->bind_param("i", $usuario_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$usuarioDados = $resultUser->fetch_assoc();

// Busca plano do usuário
$stmtPlano = $conn->prepare("SELECT nome_plano FROM planos WHERE usuario_id = ?");
$stmtPlano->bind_param("i", $usuario_id);
$stmtPlano->execute();
$resultPlano = $stmtPlano->get_result();
$plano = $resultPlano->fetch_assoc();

// Busca dados Microsoft
$stmt = $conn->prepare("SELECT * FROM microsoft WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$dados_microsoft = $result->fetch_all(MYSQLI_ASSOC);
?>

<section class="pt-20 pb-6 px-4 bg-white dark:bg-gray-900 text-gray-800 dark:text-white">
  <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
    <div class="text-center md:text-left">
      <h1 class="text-2xl font-bold text-blue-600 dark:text-yellow-500 mb-2">
        Bem-vindo, <?= htmlspecialchars($usuarioDados['nome_completo']) ?>!
      </h1>
      <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Você está logado no painel.</p>
      <a href="logout.php" class="inline-block bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-1.5 rounded transition">Sair</a>
    </div>
  </div>
</section>

<section id="Paineis" class="py-10 px-6 bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-white">
  <div class="max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-blue-600 dark:text-yellow-400">Painel Microsoft</h2>

    <!-- Pesquisa -->
    <div class="mb-4">
      <input
        type="text"
        id="filtroLicenca"
        onkeyup="filterTable(0, this.value)"
        placeholder="Pesquisar por nome da licença..."
        class="w-full md:w-1/3 px-3 py-2 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white"
      />
    </div>

    <?php if ($plano && $plano['nome_plano'] === 'X'): ?>
      <!-- Mostrar usuário e senha com botão copiar -->
      <div class="mb-6 p-4 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="text-xl font-semibold mb-2 text-green-600 dark:text-green-400">Dados do Plano X</h3>
        <div class="mb-2 flex items-center gap-2">
          <label class="w-20 font-medium">Email:</label>
          <input type="text" value="<?= htmlspecialchars($usuarioDados['usuario']) ?>" readonly id="emailCopy" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-white" />
          <button onclick="copyToClipboard('emailCopy')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Copiar</button>
        </div>
        <div class="mb-2 flex items-center gap-2">
          <label class="w-20 font-medium">Senha:</label>
          <input type="text" value="<?= htmlspecialchars($usuarioDados['senha']) ?>" readonly id="senhaCopy" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-white" />
          <button onclick="copyToClipboard('senhaCopy')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Copiar</button>
        </div>
      </div>
    <?php endif; ?>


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

  function copyToClipboard(elementId) {
    const input = document.getElementById(elementId);
    input.select();
    input.setSelectionRange(0, 99999); // Para mobile
    navigator.clipboard.writeText(input.value).then(() => {
      alert('Copiado para a área de transferência!');
    });
  }
</script>

<?php include 'footer.php'; ?>
