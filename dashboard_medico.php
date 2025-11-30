<?php
session_start();
include 'conexao.php';

// Verifica se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] !== 'medico') {
    header('Location: login_medico.php');
    exit;
}

$medico_id = $_SESSION['usuario_id'];
$medico_nome = $_SESSION['usuario_nome'];

include 'header.php';

// Buscar assinaturas médicas do médico logado
$sql = "SELECT * FROM assinaturas_medicas WHERE medico_id = ? ORDER BY data_cadastro DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $medico_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<section class="min-h-screen bg-gray-100 dark:bg-gray-900 p-6">
  <div class="max-w-7xl mx-auto">

    <header class="mb-6 flex justify-between items-center">
      <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard Médico</h1>
      <p class="text-gray-600 dark:text-gray-300">Bem-vindo, <?= htmlspecialchars($medico_nome) ?></p>
    </header>

    <nav class="mb-8 flex gap-4">
      <a href="dashboard_medico.php" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Início</a>
      <a href="emissao_laudos.php" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Emissão de Laudos</a>
      <a href="editar_conta_medico.php" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Editar Conta</a>
      <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Sair</a>
    </nav>

    <!-- Conteúdo -->
    <section class="bg-white dark:bg-gray-800 rounded shadow p-6">
      <h2 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">Assinaturas Médicas</h2>

      <a href="cadastro_assinatura.php" class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Cadastrar Nova Assinatura</a>

      <?php if ($result->num_rows > 0): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Arquivo</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Cadastro</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ativo</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
            <?php while ($assinatura = $result->fetch_assoc()): ?>
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100"><?= htmlspecialchars($assinatura['nome']) ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300"><?= nl2br(htmlspecialchars($assinatura['descricao'])) ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-blue-600 dark:text-blue-400">
                  <?php if ($assinatura['arquivo'] && file_exists('uploads/assinaturas/' . $assinatura['arquivo'])): ?>
                    <a href="<?= 'uploads/assinaturas/' . htmlspecialchars($assinatura['arquivo']) ?>" target="_blank" class="underline hover:text-blue-800">Ver arquivo</a>
                  <?php else: ?>
                    <span class="text-gray-400">Nenhum arquivo</span>
                  <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400"><?= date('d/m/Y H:i', strtotime($assinatura['data_cadastro'])) ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  <?= $assinatura['ativo'] ? 'Sim' : 'Não' ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  <a href="editar_assinatura.php?id=<?= $assinatura['id'] ?>" class="text-yellow-500 hover:text-yellow-700 mr-2" title="Editar">
                    <i data-lucide="edit-2" class="w-5 h-5 inline"></i>
                  </a>
                  <a href="excluir_assinatura.php?id=<?= $assinatura['id'] ?>" onclick="return confirm('Deseja realmente excluir esta assinatura?')" class="text-red-600 hover:text-red-800" title="Excluir">
                    <i data-lucide="trash" class="w-5 h-5 inline"></i>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <p class="text-gray-600 dark:text-gray-400">Nenhuma assinatura médica cadastrada ainda.</p>
      <?php endif; ?>
    </section>

  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    lucide.createIcons();
  });
</script>

<?php
include 'footer.php';
?>
