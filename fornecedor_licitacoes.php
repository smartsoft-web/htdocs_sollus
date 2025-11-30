<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Verifica se o usuário é fornecedor
$check = $conn->prepare("SELECT * FROM usuarios WHERE id = ? AND (nivel_acesso = 'fornecedores' OR tipo_usuario = 'fornecedores')");
$check->bind_param("i", $usuario_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-center text-red-600 mt-10 font-semibold'>Acesso negado.</p>";
    exit;
}

include 'header.php';

// Busca licitações abertas
$sql = "SELECT * FROM licitacoes WHERE data_fechamento >= CURDATE() ORDER BY data_abertura DESC";
$res = $conn->query($sql);
?>

<div class="max-w-4xl mx-auto p-6 mt-20">

    <h2 class="text-3xl font-bold text-blue-700 mb-6">Licitações Abertas</h2>

    <?php if ($res->num_rows === 0): ?>
        <p class="text-gray-600 text-center">Nenhuma licitação aberta no momento.</p>
    <?php endif; ?>

    <?php while($row = $res->fetch_assoc()): ?>
        <?php
            $licitacao_id = $row['id'];

            // Verifica se o fornecedor já demonstrou interesse nesta licitação
            $check_interesse = $conn->prepare("SELECT id FROM licitacoes_precadastro WHERE fornecedor_id = ? AND licitacao_id = ?");
            $check_interesse->bind_param("ii", $usuario_id, $licitacao_id);
            $check_interesse->execute();
            $resultado_interesse = $check_interesse->get_result();
            $ja_interessado = $resultado_interesse->num_rows > 0;

            // Verifica se o fornecedor está aprovado na licitacao_fornecedor
            $check_aprovado = $conn->prepare("SELECT id FROM licitacao_fornecedor WHERE fornecedor_id = ? AND licitacao_id = ?");
            $check_aprovado->bind_param("ii", $usuario_id, $licitacao_id);
            $check_aprovado->execute();
            $resultado_aprovado = $check_aprovado->get_result();
            $aprovado = $resultado_aprovado->num_rows > 0;
        ?>
        <div class="border border-gray-300 rounded-lg p-5 mb-6 shadow hover:shadow-md transition">
            <h3 class="text-xl font-semibold mb-2 text-gray-800"><?= htmlspecialchars($row['titulo']) ?></h3>
            <p class="text-gray-700 whitespace-pre-line mb-4"><?= nl2br(htmlspecialchars($row['descricao'])) ?></p>
            <p class="text-sm text-gray-500 mb-4">
                <strong>Data Abertura:</strong> <?= date("d/m/Y", strtotime($row['data_abertura'])) ?> |
                <strong>Data Fechamento:</strong> <?= date("d/m/Y", strtotime($row['data_fechamento'])) ?>
            </p>

            <div class="flex gap-4 flex-wrap">
                <form method="GET" action="detalhe.php" class="inline">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        Ver Detalhes
                    </button>
                </form>

                <?php if ($aprovado): ?>
                    <form method="GET" action="acompanhar.php" class="inline">
                        <input type="hidden" name="licitacao_id" value="<?= $row['id'] ?>">
                        <button type="submit" 
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                            Acompanhar
                        </button>
                    </form>
                <?php elseif ($ja_interessado): ?>
                    <form method="POST" action="cancelar_interesse.php" class="inline">
                        <input type="hidden" name="licitacao_id" value="<?= $row['id'] ?>">
                        <button type="submit" 
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                            Cancelar Interesse
                        </button>
                    </form>
                <?php else: ?>
                    <form method="POST" action="pre_cadastrar_licitacao.php" class="inline">
                        <input type="hidden" name="licitacao_id" value="<?= $row['id'] ?>">
                        <button type="submit" 
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                            Pré-Cadastrar Interesse
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>
