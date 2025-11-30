<?php
include 'conexao.php';
include 'header.php';

// Lógica de busca
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$sql = "SELECT l.id, l.titulo, l.descricao, l.data_abertura, l.data_fechamento, e.nome_empresa 
        FROM licitacoes l
        LEFT JOIN empresa e ON e.id = l.empresa_id";

if ($busca !== '') {
    $sql .= " WHERE l.titulo LIKE ?";
    $stmt = $conn->prepare($sql);
    $likeBusca = "%$busca%";
    $stmt->bind_param("s", $likeBusca);
} else {
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<div class="max-w-6xl mx-auto p-4">
    <form method="GET" class="mb-6">
        <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Buscar licitação por título..."
               class="w-full p-3 rounded border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php while ($row = $result->fetch_assoc()): ?>
            <a href="detalhe.php?id=<?= $row['id'] ?>" class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                <h2 class="text-xl font-semibold text-blue-600 mb-2"><?= htmlspecialchars($row['titulo']) ?></h2>
                <p class="text-sm text-gray-600 mb-3"><?= htmlspecialchars(mb_strimwidth($row['descricao'], 0, 100, '...')) ?></p>
                <div class="text-sm text-gray-700">
                    <p><strong>Empresa:</strong> <?= htmlspecialchars($row['nome_empresa']) ?></p>
                    <p><strong>Início:</strong> <?= date("d/m/Y", strtotime($row['data_abertura'])) ?></p>
                    <p><strong>Encerramento:</strong> <?= date("d/m/Y", strtotime($row['data_fechamento'])) ?></p>
                </div>
            </a>
        <?php endwhile; ?>
    </div>

    <?php if ($result->num_rows == 0): ?>
        <p class="mt-10 text-center text-gray-500">Nenhuma licitação encontrada.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
