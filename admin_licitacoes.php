<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'conexao.php';

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

// Forçar temporariamente um empresa_id (só para testes!)
if (!isset($_SESSION['empresa_id'])) {
    $_SESSION['empresa_id'] = 1;
}
$empresa_id = $_SESSION['empresa_id'];

$erro = '';
$sucesso = '';
$nivel = $_SESSION['nivel_acesso'] ?? '';

function buscar_fornecedores($conn) {
    $fornecedores = [];
    $res = $conn->query("SELECT id, razao_social FROM usuarios WHERE nivel_acesso = 'fornecedores' ORDER BY razao_social ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $fornecedores[] = $row;
        }
        $res->free();
    }
    return $fornecedores;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Editar fase da licitação
    if (isset($_POST['acao']) && $_POST['acao'] === 'editar_fase') {
        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        $nova_fase = $_POST['nova_fase'] ?? '';
        $fases_validas = ['Documental', 'Financeira', 'Outros'];
        if ($licitacao_id > 0 && in_array($nova_fase, $fases_validas)) {
            $stmt = $conn->prepare("UPDATE licitacoes_nova SET fase = ? WHERE id = ?");
            $stmt->bind_param("si", $nova_fase, $licitacao_id);
            if ($stmt->execute()) {
                $sucesso = "Fase da licitação atualizada com sucesso!";
            } else {
                $erro = "Erro ao atualizar fase: " . $conn->error;
            }
            $stmt->close();
        } else {
            $erro = "Dados inválidos para atualização da fase.";
        }
    }

    // Criar nova licitação
    if (isset($_POST['acao']) && $_POST['acao'] === 'nova_licitacao') {
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $data_abertura = $_POST['data_abertura'] ?? '';
        $data_fechamento = $_POST['data_fechamento'] ?? '';

        if (!$titulo || !$descricao || !$data_abertura || !$data_fechamento) {
            $erro = "Preencha todos os campos.";
        } else {
            $stmt = $conn->prepare("INSERT INTO licitacoes_nova (titulo, descricao, data_abertura, data_fechamento, criado_em, fase, empresa_id) VALUES (?, ?, ?, ?, NOW(), 'Documental', ?)");
            $stmt->bind_param('ssssi', $titulo, $descricao, $data_abertura, $data_fechamento, $empresa_id);
            if ($stmt->execute()) {
                $sucesso = "Licitação criada com sucesso!";
            } else {
                $erro = "Erro ao criar licitação: " . $conn->error;
            }
            $stmt->close();
        }
    }

    // Upload de documento
    if (isset($_POST['acao']) && $_POST['acao'] === 'upload_documento' && isset($_POST['licitacao_id'])) {
        $licitacao_id = intval($_POST['licitacao_id']);
        $titulo_documento = trim($_POST['titulo_documento'] ?? '');
        $fase_documento = trim($_POST['fase'] ?? 'Documental');

        if ($titulo_documento === '') {
            $erro = "O título do documento é obrigatório.";
        } else {
            $upload_dir = __DIR__ . '/uploads/licitacoes/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            if (isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['documento']['tmp_name'];
                $nome_original = $_FILES['documento']['name'];
                $ext = pathinfo($nome_original, PATHINFO_EXTENSION);
                $arquivo_nome = uniqid('doc_') . '.' . $ext;
                $destino = $upload_dir . $arquivo_nome;

                if (move_uploaded_file($tmp_name, $destino)) {
                    $stmt = $conn->prepare("INSERT INTO licitacao_documentos (licitacao_id, arquivo, nome_original, titulo, fase, enviado_em) VALUES (?, ?, ?, ?, ?, NOW())");
                    $stmt->bind_param('issss', $licitacao_id, $arquivo_nome, $nome_original, $titulo_documento, $fase_documento);
                    if ($stmt->execute()) {
                        $sucesso = "Documento enviado e salvo com sucesso!";
                    } else {
                        $erro = "Erro ao salvar documento no banco: " . $conn->error;
                        unlink($destino);
                    }
                    $stmt->close();
                } else {
                    $erro = "Erro ao mover arquivo enviado.";
                }
            } else {
                $erro = "Nenhum arquivo enviado ou erro no envio.";
            }
        }
    }

    // Excluir licitação
    if (isset($_POST['acao']) && $_POST['acao'] === 'excluir_licitacao') {
        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        if ($licitacao_id > 0) {
            $stmtDocsDel = $conn->prepare("DELETE FROM licitacao_documentos WHERE licitacao_id = ?");
            $stmtDocsDel->bind_param('i', $licitacao_id);
            $stmtDocsDel->execute();
            $stmtDocsDel->close();

            $stmtForDel = $conn->prepare("DELETE FROM licitacao_fornecedor WHERE licitacao_id = ?");
            $stmtForDel->bind_param('i', $licitacao_id);
            $stmtForDel->execute();
            $stmtForDel->close();

            $stmtDel = $conn->prepare("DELETE FROM licitacoes_nova WHERE id = ?");
            $stmtDel->bind_param('i', $licitacao_id);
            if ($stmtDel->execute()) {
                $sucesso = "Licitação excluída com sucesso!";
            } else {
                $erro = "Erro ao excluir licitação: " . $conn->error;
            }
            $stmtDel->close();
        } else {
            $erro = "ID da licitação inválido para exclusão.";
        }
    }

    // Listar fornecedores vinculados (AJAX)
    if (isset($_POST['acao']) && $_POST['acao'] === 'listar_fornecedores') {
        header('Content-Type: application/json');
        if (ob_get_length()) ob_end_clean();

        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        if ($licitacao_id <= 0) {
            echo json_encode([]);
            exit;
        }

        $sql = "SELECT u.id AS fornecedor_id, u.razao_social FROM usuarios u
                INNER JOIN licitacao_fornecedor lf ON u.id = lf.fornecedor_id
                WHERE lf.licitacao_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $licitacao_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $fornecedores = [];
        while ($row = $res->fetch_assoc()) {
            $fornecedores[] = $row;
        }
        $stmt->close();
        echo json_encode($fornecedores);
        exit;
    }

    // Atribuir fornecedor (AJAX)
    if (isset($_POST['acao']) && $_POST['acao'] === 'atribuir_fornecedor') {
        header('Content-Type: application/json');
        if (ob_get_length()) ob_end_clean();

        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        $fornecedor_id = intval($_POST['fornecedor_id'] ?? 0);

        if ($licitacao_id > 0 && $fornecedor_id > 0) {
            $stmtCheck = $conn->prepare("SELECT id FROM licitacao_fornecedor WHERE licitacao_id = ? AND fornecedor_id = ?");
            $stmtCheck->bind_param('ii', $licitacao_id, $fornecedor_id);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();

            if ($resCheck->num_rows > 0) {
                echo json_encode(['success' => false, 'msg' => 'Fornecedor já atribuído.']);
                exit;
            }

            $stmtIns = $conn->prepare("INSERT INTO licitacao_fornecedor (licitacao_id, fornecedor_id) VALUES (?, ?)");
            $stmtIns->bind_param('ii', $licitacao_id, $fornecedor_id);
            if ($stmtIns->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Erro ao atribuir fornecedor.']);
            }
            $stmtCheck->close();
            $stmtIns->close();
        } else {
            echo json_encode(['success' => false, 'msg' => 'Dados inválidos.']);
        }
        exit;
    }

    // Remover fornecedor (AJAX)
    if (isset($_POST['acao']) && $_POST['acao'] === 'remover_fornecedor') {
        header('Content-Type: application/json');
        if (ob_get_length()) ob_end_clean();

        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        $fornecedor_id = intval($_POST['fornecedor_id'] ?? 0);

        if ($licitacao_id > 0 && $fornecedor_id > 0) {
            $stmtDel = $conn->prepare("DELETE FROM licitacao_fornecedor WHERE licitacao_id = ? AND fornecedor_id = ?");
            $stmtDel->bind_param('ii', $licitacao_id, $fornecedor_id);
            if ($stmtDel->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Erro ao remover fornecedor.']);
            }
            $stmtDel->close();
        } else {
            echo json_encode(['success' => false, 'msg' => 'Dados inválidos.']);
        }
        exit;
    }
}

// Buscar todas licitações (usando tabela correta!)
$licitacoes = [];
$res = $conn->query("SELECT * FROM licitacoes_nova ORDER BY criado_em DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $licitacoes[] = $row;
    }
    $res->free();
}

$fornecedores = buscar_fornecedores($conn);

include 'header.php';
?>

<!-- Mensagens de erro/sucesso -->
<?php if ($erro): ?>
    <div class="max-w-4xl mx-auto mt-6 p-4 bg-red-200 text-red-800 rounded"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>
<?php if ($sucesso): ?>
    <div class="max-w-4xl mx-auto mt-6 p-4 bg-green-200 text-green-800 rounded"><?= htmlspecialchars($sucesso) ?></div>
<?php endif; ?>

<div class="max-w-6xl mx-auto mt-10 px-4">
    <h1 class="text-4xl font-bold mb-6 text-blue-700">Painel de Licitações</h1>

    <!-- Formulário para criar nova licitação -->
    <form method="POST" class="mb-12 bg-white dark:bg-gray-800 p-6 rounded shadow" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="nova_licitacao" />
        <h2 class="text-2xl font-semibold mb-4">Criar Nova Licitação</h2>

        <label class="block mb-2 font-semibold" for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" class="w-full mb-4 p-2 border rounded" required />

        <label class="block mb-2 font-semibold" for="descricao">Descrição</label>
        <textarea name="descricao" id="descricao" rows="4" class="w-full mb-4 p-2 border rounded" required></textarea>

        <label class="block mb-2 font-semibold" for="data_abertura">Data de Abertura</label>
        <input type="date" name="data_abertura" id="data_abertura" class="mb-4 p-2 border rounded" required />

        <label class="block mb-4 font-semibold" for="data_fechamento">Data de Fechamento</label>
        <input type="date" name="data_fechamento" id="data_fechamento" class="mb-4 p-2 border rounded" required />

        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Criar Licitação</button>
    </form>

    <!-- Tabela de licitações -->
    <table class="w-full border-collapse border border-gray-300 dark:border-gray-600 rounded shadow overflow-hidden">
        <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">ID</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Título</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Fase</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Abertura</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Fechamento</th>
                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($licitacoes as $lic): ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                    <td class="border border-gray-300 dark:border-gray-600 px-4 py-2"><?= htmlspecialchars($lic['id']) ?></td>
                    <td class="border border-gray-300 dark:border-gray-600 px-4 py-2"><?= htmlspecialchars($lic['titulo']) ?></td>
                    <td class="border border-gray-300 dark:border-gray-600 px-4 py-2">
                        <form method="POST" class="inline">
                            <input type="hidden" name="acao" value="editar_fase" />
                            <input type="hidden" name="licitacao_id" value="<?= htmlspecialchars($lic['id']) ?>" />
                            <select name="nova_fase" onchange="this.form.submit()" class="border rounded p-1">
                                <?php
                                $fases = ['Documental', 'Financeira', 'Outros'];
                                foreach ($fases as $fase):
                                ?>
                                    <option value="<?= $fase ?>" <?= ($lic['fase'] === $fase ? 'selected' : '') ?>><?= $fase ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td class="border border-gray-300 dark:border-gray-600 px-4 py-2"><?= htmlspecialchars($lic['data_abertura']) ?></td>
                    <td class="border border-gray-300 dark:border-gray-600 px-4 py-2"><?= htmlspecialchars($lic['data_fechamento']) ?></td>
                    <td class="border border-gray-300 dark:border-gray-600 px-4 py-2 space-x-2">
                    <a href="enviar_documento.php?id=<?= htmlspecialchars($lic['id']) ?>" class="text-blue-600 hover:underline">Upload de Documentos</a>    
                    <a href="detalhe.php?id=<?= htmlspecialchars($lic['id']) ?>" class="text-blue-600 hover:underline">Detalhes</a>
                        <form method="POST" class="inline" onsubmit="return confirm('Confirma exclusão da licitação?');">
                            <input type="hidden" name="acao" value="excluir_licitacao" />
                            <input type="hidden" name="licitacao_id" value="<?= htmlspecialchars($lic['id']) ?>" />
                            <button type="submit" class="text-red-600 hover:underline">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($licitacoes)): ?>
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-600 italic">Nenhuma licitação cadastrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Modal para upload de documento -->
    <div id="modalUpload" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity">
        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg max-w-md w-full p-6 relative">
            <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Enviar Documento</h3>
            <form method="POST" enctype="multipart/form-data" id="formUploadDocumento">
                <input type="hidden" name="acao" value="upload_documento" />
                <input type="hidden" name="licitacao_id" id="upload_licitacao_id" value="" />
                <label class="block mb-2 font-semibold" for="titulo_documento">Título do Documento</label>
                <input type="text" name="titulo_documento" id="titulo_documento" class="w-full mb-4 p-2 border rounded" required />
                
                <label class="block mb-2 font-semibold" for="fase">Fase do Documento</label>
                <select name="fase" id="fase" class="w-full mb-4 p-2 border rounded">
                    <option value="Documental">Documental</option>
                    <option value="Financeira">Financeira</option>
                    <option value="Outros">Outros</option>
                </select>

                <label class="block mb-2 font-semibold" for="documento">Arquivo</label>
                <input type="file" name="documento" id="documento" class="w-full mb-4" required />

                <div class="flex justify-end space-x-4">
                    <button type="button" id="btnCancelarUpload" class="px-4 py-2 bg-gray-400 hover:bg-gray-500 rounded">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Enviar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Controle do modal upload
const modalUpload = document.getElementById('modalUpload');
const formUpload = document.getElementById('formUploadDocumento');
const btnCancelarUpload = document.getElementById('btnCancelarUpload');

function abrirModalUpload(id) {
    document.getElementById('upload_licitacao_id').value = id;
    modalUpload.classList.remove('opacity-0', 'pointer-events-none');
    modalUpload.classList.add('opacity-100');
}

btnCancelarUpload.addEventListener('click', () => {
    modalUpload.classList.add('opacity-0', 'pointer-events-none');
    modalUpload.classList.remove('opacity-100');
});

// Fechar modal clicando fora da caixa
modalUpload.addEventListener('click', e => {
    if (e.target === modalUpload) {
        modalUpload.classList.add('opacity-0', 'pointer-events-none');
        modalUpload.classList.remove('opacity-100');
    }
});

// Fechar modal com ESC
document.addEventListener('keydown', e => {
    if (e.key === "Escape" && !modalUpload.classList.contains('opacity-0')) {
        modalUpload.classList.add('opacity-0', 'pointer-events-none');
        modalUpload.classList.remove('opacity-100');
    }
});
</script>

<?php include 'footer.php'; ?>
