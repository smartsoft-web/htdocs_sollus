<?php
include 'conexao.php';

$hoje = date('Y-m-d');
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

// Monta a consulta com filtro de data e pesquisa por título
$sql = "SELECT id, titulo, descricao, data_abertura, data_fechamento 
        FROM licitacoes 
        WHERE data_fechamento >= ?";

// Se houver busca, adiciona ao SQL
if (!empty($busca)) {
    $sql .= " AND titulo LIKE ?";
}

$sql .= " ORDER BY data_abertura DESC";

$stmt = $conn->prepare($sql);
if (!empty($busca)) {
    $likeBusca = '%' . $busca . '%';
    $stmt->bind_param("ss", $hoje, $likeBusca);
} else {
    $stmt->bind_param("s", $hoje);
}
$stmt->execute();
$result = $stmt->get_result();
$licitacoes = $result->fetch_all(MYSQLI_ASSOC);

include 'header.php';
?>

<div class="max-w-7xl mx-auto mt-24 px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-extrabold mb-6 text-center text-blue-700 dark:text-blue-400"></h1>

    <!-- Barra de busca -->
    <form method="GET" action="lista_licitacoes.php" class="mb-10 max-w-xl mx-auto">
        <div class="flex items-center gap-2">
            <input type="text" name="busca" placeholder="Buscar por título..." value="<?= htmlspecialchars($busca) ?>"
                   class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold transition">
                Buscar
            </button>
        </div>
    </form>

    <?php if (empty($licitacoes)): ?>
        <p class="text-center text-gray-600 dark:text-gray-400 italic">Nenhuma licitação encontrada.</p>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($licitacoes as $lic): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 flex flex-col hover:shadow-2xl transition-all duration-300 border border-gray-200 dark:border-gray-700">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-3 line-clamp-2">
                        <?= htmlspecialchars($lic['titulo']) ?>
                    </h2>

                    <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-4">
                        <?= htmlspecialchars($lic['descricao']) ?>
                    </p>

                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-4 space-y-1">
                        <div><strong>Abertura:</strong> <?= date('d/m/Y', strtotime($lic['data_abertura'])) ?></div>
                        <div><strong>Fechamento:</strong> <?= date('d/m/Y', strtotime($lic['data_fechamento'])) ?></div>
                    </div>

                    <a href="detalhe.php?id=<?= $lic['id'] ?>"
                       class="mt-auto inline-block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                        Ver Detalhes
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
