<?php
session_start();
include 'conexao.php';
include 'header.php'; // Inclui seu header padrão

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Buscar auditorias
$sql = "SELECT a.id, u.nome_completo, a.acao, a.tabela_afetada, a.registro_id, a.detalhes, a.ip_origem, a.data_hora
        FROM auditoria a
        JOIN usuarios u ON a.usuario_id = u.id
        ORDER BY a.data_hora DESC";
$result = $conn->query($sql);
?>

<section class="min-h-screen p-6 bg-gray-100 dark:bg-gray-900">
  <div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-white">Registro de Auditorias</h1>

    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow rounded-lg">
      <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">ID</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Usuário</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Ação</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tabela</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Registro ID</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Detalhes</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">IP</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Data/Hora</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr class="hover:bg-gray-100 dark:hover:bg-gray-700">
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['id']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['nome_completo']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['acao']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['tabela_afetada']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['registro_id']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['detalhes']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['ip_origem']) ?></td>
                <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-200"><?= htmlspecialchars($row['data_hora']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" class="px-4 py-4 text-center text-gray-500 dark:text-gray-300">Nenhum registro de auditoria encontrado.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
