<?php
session_start();
require __DIR__ . '/../config/db.php';

// Verifica login e tipo de usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../login.php");
    exit;
}

// Consulta de turmas usando PDO
try {
    $stmt = $pdo->query("SELECT id, nome, criado_em FROM turmas ORDER BY id DESC");
    $turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar turmas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minhas Turmas</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="max-w-5xl mx-auto py-10 px-4">
    <header class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-blue-700">Minhas Turmas</h1>
      <a href="nova_turma.php" 
         class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
         Nova Turma
      </a>
    </header>

    <?php if (!empty($turmas)): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow-lg rounded-lg">
          <thead class="bg-blue-600 text-white">
            <tr>
              <th class="px-6 py-3 text-left">ID</th>
              <th class="px-6 py-3 text-left">Nome</th>
              <th class="px-6 py-3 text-left">Criado em</th>
              <th class="px-6 py-3 text-center">Ações</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($turmas as $turma): 
              $data = $turma['criado_em'] ? date('d/m/Y H:i', strtotime($turma['criado_em'])) : '—';
            ?>
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4"><?= htmlspecialchars($turma['id']) ?></td>
                <td class="px-6 py-4"><?= htmlspecialchars($turma['nome']) ?></td>
                <td class="px-6 py-4"><?= $data ?></td>
                <td class="px-6 py-4 text-center space-x-3">
                  <a href="editar_turma.php?id=<?= $turma['id'] ?>" 
                     class="text-yellow-500 hover:underline">Editar</a>
                  <a href="excluir_turma.php?id=<?= $turma['id'] ?>" 
                     onclick="return confirm('Tem certeza que deseja excluir esta turma?')" 
                     class="text-red-600 hover:underline">Excluir</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-gray-600 mt-4">Nenhuma turma cadastrada ainda.</p>
    <?php endif; ?>
  </div>
</body>
</html>
