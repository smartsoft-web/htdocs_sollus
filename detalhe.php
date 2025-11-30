<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID da licitação inválido.");
}

// Buscar dados da licitação
$stmt = $conn->prepare("SELECT * FROM licitacoes_nova WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$lic = $res->fetch_assoc();
$stmt->close();

if (!$lic) {
    die("Licitação não encontrada.");
}

// Buscar documentos anexados
$docs = [];
$stmtDocs = $conn->prepare("SELECT * FROM licitacao_documentos WHERE licitacao_id = ?");
$stmtDocs->bind_param('i', $id);
$stmtDocs->execute();
$resDocs = $stmtDocs->get_result();
while ($row = $resDocs->fetch_assoc()) {
    $docs[] = $row;
}
$stmtDocs->close();

// Buscar fornecedores atribuídos
$fornecedores = [];
$sql = "SELECT u.id, u.razao_social FROM usuarios u
        INNER JOIN licitacao_fornecedor lf ON u.id = lf.fornecedor_id
        WHERE lf.licitacao_id = ?";
$stmtForn = $conn->prepare($sql);
$stmtForn->bind_param('i', $id);
$stmtForn->execute();
$resForn = $stmtForn->get_result();
while ($row = $resForn->fetch_assoc()) {
    $fornecedores[] = $row;
}
$stmtForn->close();

include 'header.php';
?>

<section class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg mt-10">
  <h1 class="text-3xl font-bold mb-6 text-blue-700 dark:text-blue-400">Detalhes da Licitação #<?= htmlspecialchars($lic['id']) ?></h1>

  <div class="mb-6 space-y-3 text-gray-800 dark:text-gray-200">
    <p><span class="font-semibold">Título:</span> <?= htmlspecialchars($lic['titulo']) ?></p>
    <p><span class="font-semibold">Descrição:</span> <br><span class="whitespace-pre-line"><?= nl2br(htmlspecialchars($lic['descricao'])) ?></span></p>
    <p><span class="font-semibold">Fase:</span> <span class="text-indigo-600 font-medium"><?= htmlspecialchars($lic['fase']) ?></span></p>
    <p><span class="font-semibold">Data de abertura:</span> 
    <?= htmlspecialchars((new DateTime($lic['data_abertura']))->format('d/m/Y')) ?>
</p>
<p><span class="font-semibold">Data de fechamento:</span> 
    <?= htmlspecialchars((new DateTime($lic['data_fechamento']))->format('d/m/Y')) ?>
</p>

  </div>

  <div class="mb-8">
    <h2 class="text-2xl font-semibold mb-4 text-gray-900 dark:text-gray-100 border-b border-blue-500 pb-2">Documentos Anexados</h2>
    <?php if (count($docs) > 0): ?>
      <ul class="space-y-3 max-h-64 overflow-y-auto">
        <?php foreach ($docs as $doc): ?>
          <li class="bg-gray-100 dark:bg-gray-700 rounded p-3 hover:bg-blue-50 dark:hover:bg-blue-900 transition flex flex-col md:flex-row md:justify-between md:items-center">
            <a href="uploads/licitacoes/<?= rawurlencode($doc['arquivo']) ?>" target="_blank" class="text-blue-700 dark:text-blue-400 font-semibold hover:underline">
              <?= htmlspecialchars($doc['titulo']) ?> (<?= htmlspecialchars($doc['nome_original']) ?>)
            </a>
            <span class="text-sm text-gray-600 dark:text-gray-300 mt-1 md:mt-0">Fase: <span class="font-medium"><?= htmlspecialchars($doc['fase']) ?></span></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="text-gray-600 dark:text-gray-400 italic">Nenhum documento anexado.</p>
    <?php endif; ?>
  </div>

  <div class="mb-6">
    <h2 class="text-2xl font-semibold mb-4 text-gray-900 dark:text-gray-100 border-b border-blue-500 pb-2">Fornecedores Atribuídos</h2>
    <?php if (count($fornecedores) > 0): ?>
      <ul class="space-y-2">
        <?php foreach ($fornecedores as $forn): ?>
          <li class="bg-gray-100 dark:bg-gray-700 rounded p-3 hover:bg-green-50 dark:hover:bg-green-900 transition font-medium text-gray-800 dark:text-gray-200">
            <?= htmlspecialchars($forn['razao_social']) ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="text-gray-600 dark:text-gray-400 italic">Nenhum fornecedor atribuído.</p>
    <?php endif; ?>
  </div>

  <p class="mt-8">
    <a href="licitacoes.php" class="inline-block px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-400">
      &larr; Voltar para a lista de licitações
    </a>
  </p>
</section>


<?php include 'footer.php'; ?>
