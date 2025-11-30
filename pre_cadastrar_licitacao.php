<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';  // Inclui o cabeçalho e Tailwind

$usuario_id = $_SESSION['usuario_id'];
$licitacao_id = intval($_POST['licitacao_id'] ?? 0);

if ($licitacao_id <= 0) {
    echo '<p class="text-red-600 font-semibold">Licitação inválida.</p>';
    echo '<a href="fornecedor_licitacoes.php" class="text-blue-600 underline">Voltar para Licitações</a>';
    include 'footer.php';
    exit;
}

// Verifica se já existe o pré-cadastro
$check = $conn->prepare("SELECT id FROM licitacoes_precadastro WHERE fornecedor_id = ? AND licitacao_id = ?");
$check->bind_param("ii", $usuario_id, $licitacao_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo '<p class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6">Você já demonstrou interesse nesta licitação.</p>';
} else {
    // Insere o pré-cadastro
    $insert = $conn->prepare("INSERT INTO licitacoes_precadastro (fornecedor_id, licitacao_id) VALUES (?, ?)");
    $insert->bind_param("ii", $usuario_id, $licitacao_id);
    if ($insert->execute()) {
        echo '<p class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">Pré-cadastro realizado com sucesso!</p>';
    } else {
        echo '<p class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">Erro ao realizar pré-cadastro. Tente novamente.</p>';
        include 'footer.php';
        exit;
    }
}

// Buscar detalhes da licitação
$stmt = $conn->prepare("SELECT * FROM licitacoes WHERE id = ?");
$stmt->bind_param("i", $licitacao_id);
$stmt->execute();
$licitacao = $stmt->get_result()->fetch_assoc();

if (!$licitacao) {
    echo '<p class="text-red-600 font-semibold">Detalhes da licitação não encontrados.</p>';
    echo '<a href="fornecedor_licitacoes.php" class="text-blue-600 underline">Voltar para Licitações</a>';
    include 'footer.php';
    exit;
}
?>

<div class="bg-white p-6 rounded shadow-md">
  <h2 class="text-2xl font-bold mb-4">Detalhes da Licitação</h2>
  <p><strong class="font-semibold">Título:</strong> <?= htmlspecialchars($licitacao['titulo']) ?></p>
  <p class="mt-3"><strong class="font-semibold">Descrição:</strong><br><?= nl2br(htmlspecialchars($licitacao['descricao'])) ?></p>
  <p class="mt-3"><strong class="font-semibold">Data de Abertura:</strong> <?= $licitacao['data_abertura'] ?></p>
  <p><strong class="font-semibold">Data de Fechamento:</strong> <?= $licitacao['data_fechamento'] ?></p>
  <p><strong class="font-semibold">Fase:</strong> <?= htmlspecialchars($licitacao['fase']) ?></p>
  <a href="fornecedor_licitacoes.php" class="inline-block mt-6 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">← Voltar para Licitações</a>
</div>

<?php include 'footer.php'; ?>
