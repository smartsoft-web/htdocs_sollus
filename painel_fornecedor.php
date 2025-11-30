<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['nivel_acesso'], $_SESSION['tipo_usuario']) || 
    $_SESSION['nivel_acesso'] !== 'fornecedores' || 
    $_SESSION['tipo_usuario'] !== 'fornecedores') {
    die("Acesso restrito.");
}

$id_fornecedor = $_SESSION['id'];

// Buscar licitações abertas com verificação se o fornecedor já está inscrito
$sql = "SELECT l.id, l.titulo, l.descricao, l.data_abertura, l.data_fechamento,
        (SELECT COUNT(*) FROM licitacao_fornecedor lf 
         WHERE lf.licitacao_id = l.id AND lf.fornecedor_id = ?) AS ja_cadastrado
        FROM licitacoes l
        WHERE l.data_fechamento >= CURDATE()
        ORDER BY l.data_fechamento ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_fornecedor);
$stmt->execute();
$licitacoes = $stmt->get_result();

include 'header.php';
?>

<div class="max-w-6xl mx-auto mt-10 px-4">
  <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Licitações Abertas</h1>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php while ($l = $licitacoes->fetch_assoc()): ?>
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition duration-200 border border-gray-100">
        <h2 class="text-xl font-bold text-blue-700"><?= htmlspecialchars($l['titulo']) ?></h2>
        <p class="text-gray-600 mt-2 mb-4">
          <?= htmlspecialchars(mb_strimwidth($l['descricao'], 0, 100, '...')) ?>
        </p>
        <p class="text-sm text-gray-500 mb-1">
          <strong>Abertura:</strong> <?= date('d/m/Y', strtotime($l['data_abertura'])) ?>
        </p>
        <p class="text-sm text-gray-500 mb-3">
          <strong>Fechamento:</strong> <?= date('d/m/Y', strtotime($l['data_fechamento'])) ?>
        </p>

        <?php if ($l['ja_cadastrado']): ?>
          <span class="text-green-600 font-semibold">✅ Você já está pré-cadastrado</span>
        <?php else: ?>
          <form action="cadastrar_em_licitacao.php" method="POST">
            <input type="hidden" name="licitacao_id" value="<?= $l['id'] ?>">
            <button type="submit"
              class="w-full mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
              Fazer Pré-Cadastro
            </button>
          </form>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>

  <?php if ($licitacoes->num_rows === 0): ?>
    <p class="text-center text-gray-500 mt-10">Nenhuma licitação disponível no momento.</p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
