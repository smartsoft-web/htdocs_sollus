<?php
session_start();
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT id, titulo, conteudo FROM lixeira_documentos WHERE usuario_id = ? ORDER BY criado_em DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "<p class='text-sm text-gray-500 dark:text-gray-400'>Nenhum documento na lixeira.</p>";
  exit;
}

while ($doc = $result->fetch_assoc()) {
  echo "<div class='p-4 bg-gray-100 dark:bg-gray-800 rounded shadow mb-4'>
          <h3 class='font-bold text-blue-700 dark:text-yellow-400 mb-2'>" . htmlspecialchars($doc['titulo']) . "</h3>
          <p class='text-sm text-gray-600 dark:text-gray-300 mb-4'>" . htmlspecialchars(mb_strimwidth(strip_tags($doc['conteudo']), 0, 100, "...")) . "</p>
          <div class='flex gap-2'>
            <button onclick='restaurarDocumento(" . $doc['id'] . ")' class='text-sm bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded shadow'>
              Restaurar
            </button>
            <button onclick='deletarDocumento(" . $doc['id'] . ")' class='text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded shadow'>
              Deletar
            </button>
          </div>
        </div>";
}
?>












