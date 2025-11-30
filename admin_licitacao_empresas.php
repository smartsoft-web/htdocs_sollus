<?php
session_start();
include 'conexao.php';

// Verifica se usuário é admin
if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

$erro = '';
$sucesso = '';

$licitacao_id = intval($_GET['licitacao_id'] ?? 0);
if ($licitacao_id <= 0) {
    die("Licitação inválida.");
}

// Buscar dados da licitação
$stmtLic = $conn->prepare("SELECT titulo FROM licitacoes WHERE id = ?");
$stmtLic->bind_param('i', $licitacao_id);
$stmtLic->execute();
$resLic = $stmtLic->get_result();
if ($resLic->num_rows === 0) {
    die("Licitação não encontrada.");
}
$licitacao = $resLic->fetch_assoc();
$stmtLic->close();

// Buscar todas empresas para seleção
$empresas = [];
$res = $conn->query("SELECT id, nome_empresa FROM empresa ORDER BY nome_empresa ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $empresas[] = $row;
    }
    $res->free();
}

// Processar POST: adicionar ou remover empresa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['acao'])) {
        if ($_POST['acao'] === 'adicionar_empresa') {
            $empresa_id = intval($_POST['empresa_id'] ?? 0);
            if ($empresa_id > 0) {
                // Verifica se já existe
                $stmtCheck = $conn->prepare("SELECT id FROM licitacao_empresa WHERE licitacao_id = ? AND empresa_id = ?");
                $stmtCheck->bind_param('ii', $licitacao_id, $empresa_id);
                $stmtCheck->execute();
                $resCheck = $stmtCheck->get_result();
                if ($resCheck->num_rows > 0) {
                    $erro = "Empresa já atribuída a esta licitação.";
                } else {
                    $stmtIns = $conn->prepare("INSERT INTO licitacao_empresa (licitacao_id, empresa_id) VALUES (?, ?)");
                    $stmtIns->bind_param('ii', $licitacao_id, $empresa_id);
                    if ($stmtIns->execute()) {
                        $sucesso = "Empresa adicionada com sucesso!";
                    } else {
                        $erro = "Erro ao adicionar empresa: " . $conn->error;
                    }
                    $stmtIns->close();
                }
                $stmtCheck->close();
            } else {
                $erro = "Selecione uma empresa válida.";
            }
        } elseif ($_POST['acao'] === 'remover_empresa') {
            $empresa_id = intval($_POST['empresa_id'] ?? 0);
            if ($empresa_id > 0) {
                $stmtDel = $conn->prepare("DELETE FROM licitacao_empresa WHERE licitacao_id = ? AND empresa_id = ?");
                $stmtDel->bind_param('ii', $licitacao_id, $empresa_id);
                if ($stmtDel->execute()) {
                    $sucesso = "Empresa removida com sucesso!";
                } else {
                    $erro = "Erro ao remover empresa: " . $conn->error;
                }
                $stmtDel->close();
            } else {
                $erro = "Empresa inválida para remoção.";
            }
        }
    }
}

// Buscar empresas atribuídas
$empresas_atribuidas = [];
$stmtEmp = $conn->prepare("SELECT e.id, e.nome_empresa FROM empresa e INNER JOIN licitacao_empresa le ON e.id = le.empresa_id WHERE le.licitacao_id = ? ORDER BY e.nome_empresa ASC");
$stmtEmp->bind_param('i', $licitacao_id);
$stmtEmp->execute();
$resEmp = $stmtEmp->get_result();
while ($row = $resEmp->fetch_assoc()) {
    $empresas_atribuidas[] = $row;
}
$stmtEmp->close();

include 'header.php';
?>

<h1 class="text-3xl font-bold mb-6 text-blue-700">Gerenciar Empresas - Licitação: <?= htmlspecialchars($licitacao['titulo']) ?></h1>

<?php if ($erro): ?>
    <div class="mb-4 p-3 bg-red-200 text-red-800 rounded"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>
<?php if ($sucesso): ?>
    <div class="mb-4 p-3 bg-green-200 text-green-800 rounded"><?= htmlspecialchars($sucesso) ?></div>
<?php endif; ?>

<!-- Formulário para adicionar empresa -->
<form action="" method="POST" class="mb-8 bg-white dark:bg-gray-800 p-6 rounded shadow max-w-md">
    <input type="hidden" name="acao" value="adicionar_empresa" />
    <label for="empresa_id" class="block font-semibold mb-2 text-gray-800 dark:text-gray-100">Adicionar Empresa</label>
    <select name="empresa_id" id="empresa_id" required
        class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white mb-4">
        <option value="">-- Selecione uma empresa --</option>
        <?php foreach ($empresas as $empresa): ?>
            <option value="<?= $empresa['id'] ?>"><?= htmlspecialchars($empresa['nome_empresa']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded font-semibold transition">Adicionar</button>
</form>

<!-- Listagem das empresas atribuídas -->
<h2 class="text-2xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Empresas Atribuídas</h2>

<?php if (empty($empresas_atribuidas)): ?>
    <p class="text-gray-600 dark:text-gray-400">Nenhuma empresa atribuída a esta licitação.</p>
<?php else: ?>
    <table class="w-full border-collapse bg-white dark:bg-gray-800 rounded shadow max-w-3xl">
        <thead>
            <tr class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                <th class="border p-3 text-left">Nome da Empresa</th>
                <th class="border p-3 text-center w-32">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($empresas_atribuidas as $emp): ?>
                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="border p-3"><?= htmlspecialchars($emp['nome_empresa']) ?></td>
                    <td class="border p-3 text-center">
                        <form action="" method="POST" onsubmit="return confirm('Confirma remover esta empresa?');">
                            <input type="hidden" name="acao" value="remover_empresa" />
                            <input type="hidden" name="empresa_id" value="<?= $emp['id'] ?>" />
                            <button type="submit" class="bg-red-600 px-3 py-1 rounded text-white hover:bg-red-700">Remover</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p class="mt-8">
    <a href="admin_licitacoes.php" class="text-blue-600 hover:underline">← Voltar para Gestão de Licitações</a>
</p>

<?php
include 'footer.php';
?>
