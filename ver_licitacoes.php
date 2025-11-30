<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

$erro = '';
$sucesso = '';
$nivel = $_SESSION['nivel_acesso'] ?? '';

// Função para buscar fornecedores (usuarios com nivel_acesso = 'fornecedores')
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


// Ações POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Editar fase da licitação
    if (isset($_POST['acao']) && $_POST['acao'] === 'editar_fase') {
        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        $nova_fase = $_POST['nova_fase'] ?? '';
        $fases_validas = ['Documental', 'Financeira', 'Outros'];
        if ($licitacao_id > 0 && in_array($nova_fase, $fases_validas)) {
            $stmt = $conn->prepare("UPDATE licitacoes SET fase = ? WHERE id = ?");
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
            $stmt = $conn->prepare("INSERT INTO licitacoes (titulo, descricao, data_abertura, data_fechamento, criado_em, fase) VALUES (?, ?, ?, ?, NOW(), 'Documental')");
            $stmt->bind_param('ssss', $titulo, $descricao, $data_abertura, $data_fechamento);
            if ($stmt->execute()) {
                $sucesso = "Licitação criada com sucesso!";
            } else {
                $erro = "Erro ao criar licitação: " . $conn->error;
            }
            $stmt->close();
        }
    }

    // Upload documento (com upload real de arquivo)
    if (isset($_POST['acao']) && $_POST['acao'] === 'upload_documento' && isset($_POST['licitacao_id'])) {
        $licitacao_id = intval($_POST['licitacao_id']);
        $titulo_documento = trim($_POST['titulo_documento'] ?? '');
        $fase_documento = trim($_POST['fase'] ?? 'Documental');

        if ($titulo_documento === '') {
            $erro = "O título do documento é obrigatório.";
        } else {
            // Diretório para salvar os arquivos
            $upload_dir = __DIR__ . '/uploads/licitacoes/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            if (isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['documento']['tmp_name'];
                $nome_original = $_FILES['documento']['name'];

                // Pegando extensão do arquivo
                $ext = pathinfo($nome_original, PATHINFO_EXTENSION);

                // Criando nome único para evitar sobrescrever arquivos
                $arquivo_nome = uniqid('doc_') . '.' . $ext;

                $destino = $upload_dir . $arquivo_nome;

                if (move_uploaded_file($tmp_name, $destino)) {
                    // Inserir no banco
                    $stmt = $conn->prepare("INSERT INTO licitacao_documentos (licitacao_id, arquivo, nome_original, titulo, fase, enviado_em) VALUES (?, ?, ?, ?, ?, NOW())");
                    $stmt->bind_param('issss', $licitacao_id, $arquivo_nome, $nome_original, $titulo_documento, $fase_documento);

                    if ($stmt->execute()) {
                        $sucesso = "Documento enviado e salvo com sucesso!";
                    } else {
                        $erro = "Erro ao salvar documento no banco: " . $conn->error;
                        // Remove arquivo se erro no banco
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
            // Excluir documentos vinculados (opcional, para manter banco limpo)
            $stmtDocsDel = $conn->prepare("DELETE FROM licitacao_documentos WHERE licitacao_id = ?");
            $stmtDocsDel->bind_param('i', $licitacao_id);
            $stmtDocsDel->execute();
            $stmtDocsDel->close();

            // Excluir fornecedores vinculados (opcional)
            $stmtForDel = $conn->prepare("DELETE FROM licitacao_fornecedor WHERE licitacao_id = ?");
            $stmtForDel->bind_param('i', $licitacao_id);
            $stmtForDel->execute();
            $stmtForDel->close();

            // Excluir a licitação
            $stmtDel = $conn->prepare("DELETE FROM licitacoes WHERE id = ?");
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

// Excluir licitação
if (isset($_POST['acao']) && $_POST['acao'] === 'excluir_licitacao') {
    $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
    if ($licitacao_id > 0) {
        // Excluir documentos vinculados
        $stmtDocsDel = $conn->prepare("DELETE FROM licitacao_documentos WHERE licitacao_id = ?");
        $stmtDocsDel->bind_param('i', $licitacao_id);
        $stmtDocsDel->execute();
        $stmtDocsDel->close();

        // Excluir fornecedores vinculados
        $stmtForDel = $conn->prepare("DELETE FROM licitacao_fornecedor WHERE licitacao_id = ?");
        $stmtForDel->bind_param('i', $licitacao_id);
        $stmtForDel->execute();
        $stmtForDel->close();

        // Excluir a licitação
        $stmtDel = $conn->prepare("DELETE FROM licitacoes WHERE id = ?");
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

// Buscar todas licitações
$licitacoes = [];
$res = $conn->query("SELECT * FROM licitacoes ORDER BY criado_em DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $licitacoes[] = $row;
    }
    $res->free();
}

$fornecedores = buscar_fornecedores($conn);

include 'header.php';
?>

<h1 class="mt-20 text-3xl font-bold mb-6 text-blue-700">Gestão de Licitações</h1>


<?php if ($erro): ?>
    <div class="mb-4 p-3 bg-red-200 text-red-800 rounded"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>
<?php if ($sucesso): ?>
    <div class="mb-4 p-3 bg-green-200 text-green-800 rounded"><?= htmlspecialchars($sucesso) ?></div>
<?php endif; ?>



<!-- Listagem das licitações -->
<div id="lista_licitacoes" class="space-y-6">
<?php foreach ($licitacoes as $lic): ?>
    <div class="p-4 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="text-xl font-semibold text-blue-600"><?= htmlspecialchars($lic['titulo']) ?></h3>
        <p class="text-gray-600 dark:text-gray-400 mb-2"><?= nl2br(htmlspecialchars($lic['descricao'])) ?></p>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1"><strong>Data abertura:</strong> <?= htmlspecialchars($lic['data_abertura']) ?></p>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1"><strong>Data fechamento:</strong> <?= htmlspecialchars($lic['data_fechamento']) ?></p>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4"><strong>Fase:</strong> <?= htmlspecialchars($lic['fase'] ?? 'Documental') ?></p>

        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                class="min-w-[120px] bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-semibold"
                onclick="abrirModalFase(<?= $lic['id'] ?>, '<?= htmlspecialchars($lic['fase'] ?? 'Documental') ?>')"
            >Editar Fase</button>

            <button
                type="button"
                class="min-w-[140px] bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-semibold"
                onclick="abrirModalUpload(<?= $lic['id'] ?>)"
            >Upload Documento</button>

            <button
                type="button"
                class="min-w-[120px] btn-fornecedor bg-purple-600 px-3 py-1 rounded text-white font-semibold"
                data-id="<?= $lic['id'] ?>"
                data-titulo="<?= htmlspecialchars($lic['titulo']) ?>"
            >Fornecedores</button>

            <a href="detalhe.php?id=<?= $lic['id'] ?>" target="_blank" rel="noopener noreferrer"
               class="min-w-[110px] bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold flex items-center justify-center"
            >Ver Licitação</a>

            <!-- Botão Excluir -->
            <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta licitação?');" class="min-w-[90px]" style="display:inline;">
                <input type="hidden" name="acao" value="excluir_licitacao" />
                <input type="hidden" name="licitacao_id" value="<?= $lic['id'] ?>" />
                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold"
                >
                    Excluir
                </button>
            </form>
        </div>

    </div>
<?php endforeach; ?>
</div>


<!-- Modal Editar Fase -->
<div id="modalFase" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-80 max-w-full mx-4">
    <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Editar Fase</h2>
    <form id="formEditarFase" method="POST" class="space-y-4">
        <input type="hidden" name="acao" value="editar_fase" />
        <input type="hidden" name="licitacao_id" id="fase_licitacao_id" />
        <label for="nova_fase" class="block font-semibold mb-1">Nova Fase</label>
        <select name="nova_fase" id="nova_fase" required
            class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
            <option value="Documental">Documental</option>
            <option value="Financeira">Financeira</option>
            <option value="Outros">Outros</option>
        </select>
        <div class="flex justify-end space-x-2">
            <button type="button" onclick="fecharModal('modalFase')" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600 transition">Cancelar</button>
            <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Salvar</button>
        </div>
    </form>
  </div>
</div>

<!-- Modal Upload Documento -->
<div id="modalUpload" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-96 max-w-full mx-4">
    <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Upload Documento</h2>
<form id="formUpload" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="acao" value="upload_documento" />
        <input type="hidden" name="licitacao_id" id="upload_licitacao_id" />
        <div>
            <label for="titulo_documento" class="block font-semibold mb-1">Título do Documento *</label>
            <input type="text" name="titulo_documento" id="titulo_documento" required
                class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
            <label for="fase" class="block font-semibold mb-1">Fase</label>
            <select name="fase" id="fase" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                <option value="Documental">Documental</option>
                <option value="Financeira">Financeira</option>
                <option value="Outros">Outros</option>
            </select>
        </div>
        <div>
            <label for="documento" class="block font-semibold mb-1">Arquivo (opcional)</label>
<input type="file" name="documento" id="documento" class="w-full" />
        </div>
        <div class="flex justify-end space-x-2">
            <button type="button" onclick="fecharModal('modalUpload')" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600 transition">Cancelar</button>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">Enviar</button>
        </div>
    </form>
  </div>
</div>

<!-- Modal Fornecedores -->
<div id="modalFornecedores" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-96 max-w-full mx-4">
    <h2 id="modalTituloFornecedores" class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100"></h2>
    <input type="hidden" id="licitacaoIdFornecedores" value="" />

    <form id="formAtribuirFornecedor" class="mb-4">
<select id="selectFornecedor" required class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white mb-2">
  <?php foreach ($fornecedores as $f): ?>
    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['razao_social']) ?></option>
  <?php endforeach; ?>
</select>

      <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold transition">Atribuir Fornecedor</button>
    </form>

    <ul id="listaFornecedores" class="list-disc pl-5 max-h-60 overflow-auto text-gray-800 dark:text-gray-200"></ul>

    <button onclick="fecharModal('modalFornecedores')" class="mt-4 px-4 py-2 bg-gray-300 dark:bg-gray-700 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">Fechar</button>
  </div>
</div>

<script>
// Funções abrir e fechar modal
function abrirModalFase(id, fase) {
    document.getElementById('fase_licitacao_id').value = id;
    document.getElementById('nova_fase').value = fase;
    document.getElementById('modalFase').classList.remove('hidden');
}

function abrirModalUpload(id) {
    document.getElementById('upload_licitacao_id').value = id;
    document.getElementById('modalUpload').classList.remove('hidden');
}

function fecharModal(idModal) {
    document.getElementById(idModal).classList.add('hidden');
}

// Modal fornecedores
document.querySelectorAll('.btn-fornecedor').forEach(btn => {
    btn.addEventListener('click', function() {
        const licitacaoId = this.dataset.id;
        const licitacaoTitulo = this.dataset.titulo;
        abrirModalFornecedores(licitacaoId, licitacaoTitulo);
    });
});

function abrirModalFornecedores(licitacaoId, titulo) {
    document.getElementById('modalTituloFornecedores').textContent = "Fornecedores da licitação: " + titulo;
    document.getElementById('licitacaoIdFornecedores').value = licitacaoId;

    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `acao=listar_fornecedores&licitacao_id=${licitacaoId}`
    })
    .then(res => res.json())
    .then(data => {
        const lista = document.getElementById('listaFornecedores');
        lista.innerHTML = '';
        if (data.length === 0) {
            lista.innerHTML = '<li>Nenhum fornecedor atribuído.</li>';
        }
data.forEach(f => {
    const li = document.createElement('li');
    li.textContent = f.razao_social;
    const btnRemover = document.createElement('button');
    btnRemover.textContent = ' Remover';
    btnRemover.className = 'ml-2 text-red-600 cursor-pointer';
    btnRemover.onclick = () => removerFornecedor(licitacaoId, f.fornecedor_id);
    li.appendChild(btnRemover);
    lista.appendChild(li);
});

    });

    document.getElementById('modalFornecedores').classList.remove('hidden');
}

function removerFornecedor(licitacaoId, fornecedorId) {
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `acao=remover_fornecedor&licitacao_id=${licitacaoId}&fornecedor_id=${fornecedorId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            abrirModalFornecedores(licitacaoId, document.getElementById('modalTituloFornecedores').textContent.replace('Fornecedores da licitação: ', ''));
        } else {
            alert(data.msg || 'Erro ao remover fornecedor.');
        }
    });
}

document.getElementById('formAtribuirFornecedor').addEventListener('submit', function(e) {
    e.preventDefault();
    const licitacaoId = document.getElementById('licitacaoIdFornecedores').value;
    const fornecedorId = document.getElementById('selectFornecedor').value;

    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `acao=atribuir_fornecedor&licitacao_id=${licitacaoId}&fornecedor_id=${fornecedorId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            abrirModalFornecedores(licitacaoId, document.getElementById('modalTituloFornecedores').textContent.replace('Fornecedores da licitação: ', ''));
        } else {
            alert(data.msg || 'Erro ao atribuir fornecedor.');
        }
    });
});
</script>

<?php include 'footer.php'; ?>
