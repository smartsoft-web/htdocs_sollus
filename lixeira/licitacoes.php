<?php
session_start();
include '../conexao.php';

// Apenas admin pode acessar
if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$erro = '';
$sucesso = '';

// Ações POST para adicionar licitação, upload documentos, atribuir fornecedores
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nova licitação
    if (isset($_POST['acao']) && $_POST['acao'] === 'nova_licitacao') {
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $data_abertura = $_POST['data_abertura'] ?? '';
        $data_fechamento = $_POST['data_fechamento'] ?? '';

        if (!$titulo || !$descricao || !$data_abertura || !$data_fechamento) {
            $erro = "Preencha todos os campos da licitação.";
        } else {
            $stmt = $conn->prepare("INSERT INTO licitacoes (titulo, descricao, data_abertura, data_fechamento) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $titulo, $descricao, $data_abertura, $data_fechamento);
            if ($stmt->execute()) {
                $sucesso = "Licitação criada com sucesso!";
            } else {
                $erro = "Erro ao criar licitação: " . $conn->error;
            }
        }
    }

    // Upload documentos
    if (isset($_POST['acao']) && $_POST['acao'] === 'upload_documento' && isset($_POST['licitacao_id'])) {
        $licitacao_id = intval($_POST['licitacao_id']);

        if (!empty($_FILES['documento']['name'])) {
            $permitidos = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'txt'];
            $ext = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $permitidos)) {
                $erro = "Formato de arquivo não permitido.";
            } else {
                if (!is_dir('../uploads/licitacoes')) {
                    mkdir('../uploads/licitacoes', 0755, true);
                }
                $novo_nome = uniqid('doc_') . '.' . $ext;
                $destino = '../uploads/licitacoes/' . $novo_nome;
                if (move_uploaded_file($_FILES['documento']['tmp_name'], $destino)) {
                    $nome_original = $_FILES['documento']['name'];
                    $stmt = $conn->prepare("INSERT INTO licitacao_documentos (licitacao_id, arquivo, nome_original) VALUES (?, ?, ?)");
                    $stmt->bind_param('iss', $licitacao_id, $novo_nome, $nome_original);
                    if ($stmt->execute()) {
                        $sucesso = "Documento enviado com sucesso!";
                    } else {
                        $erro = "Erro ao salvar documento no banco.";
                    }
                } else {
                    $erro = "Erro ao enviar arquivo.";
                }
            }
        } else {
            $erro = "Nenhum arquivo selecionado.";
        }
    }

    // Atribuir fornecedor via AJAX
    if (isset($_POST['acao']) && $_POST['acao'] === 'atribuir_fornecedor') {
        $licitacao_id = intval($_POST['licitacao_id'] ?? 0);
        $fornecedor_id = intval($_POST['fornecedor_id'] ?? 0);

        if ($licitacao_id && $fornecedor_id) {
            // Verifica se fornecedor já atribuído
            $stmtCheck = $conn->prepare("SELECT id FROM licitacao_fornecedor WHERE licitacao_id = ? AND fornecedor_id = ?");
            $stmtCheck->bind_param('ii', $licitacao_id, $fornecedor_id);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();

            if ($resCheck->num_rows > 0) {
                echo json_encode(['success' => false, 'msg' => 'Fornecedor já atribuído.']);
                exit;
            }

            // Insere vínculo
            $stmtIns = $conn->prepare("INSERT INTO licitacao_fornecedor (licitacao_id, fornecedor_id) VALUES (?, ?)");
            $stmtIns->bind_param('ii', $licitacao_id, $fornecedor_id);
            if ($stmtIns->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Erro ao atribuir fornecedor.']);
            }
        } else {
            echo json_encode(['success' => false, 'msg' => 'Dados inválidos.']);
        }
        exit;
    }
}

// Buscar todas licitações para exibir
$licitacoes = [];
$res = $conn->query("SELECT * FROM licitacoes ORDER BY criado_em DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $licitacoes[] = $row;
    }
}

include '../header.php';
?>

<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-blue-700">Gestão de Licitações</h1>

    <?php if ($erro): ?>
        <div class="mb-4 p-3 bg-red-200 text-red-800 rounded"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if ($sucesso): ?>
        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <!-- Formulário nova licitação -->
    <form action="" method="POST" class="mb-8 bg-white dark:bg-gray-800 p-6 rounded shadow" novalidate>
        <input type="hidden" name="acao" value="nova_licitacao" />
        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">Nova Licitação</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="titulo" class="block font-semibold mb-1">Título *</label>
                <input type="text" name="titulo" id="titulo" required
                    class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" />
            </div>
            <div>
                <label for="data_abertura" class="block font-semibold mb-1">Data de Abertura *</label>
                <input type="date" name="data_abertura" id="data_abertura" required
                    class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" />
            </div>
            <div>
                <label for="data_fechamento" class="block font-semibold mb-1">Data de Fechamento *</label>
                <input type="date" name="data_fechamento" id="data_fechamento" required
                    class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" />
            </div>
            <div>
                <label for="descricao" class="block font-semibold mb-1">Descrição *</label>
                <textarea name="descricao" id="descricao" rows="3" required
                    class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white"></textarea>
            </div>
        </div>
        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded font-semibold transition">Criar Licitação</button>
    </form>

    <!-- Cards das licitações -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($licitacoes as $lic): ?>
            <div class="bg-white dark:bg-gray-800 p-6 rounded shadow flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($lic['titulo']) ?></h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-3 line-clamp-3"><?= htmlspecialchars($lic['descricao']) ?></p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Abertura: <?= htmlspecialchars($lic['data_abertura']) ?></p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Fechamento: <?= htmlspecialchars($lic['data_fechamento']) ?></p>

                    <!-- Formulário upload documentos -->
                    <form action="" method="POST" enctype="multipart/form-data" class="mb-3">
                        <input type="hidden" name="acao" value="upload_documento" />
                        <input type="hidden" name="licitacao_id" value="<?= $lic['id'] ?>" />
                        <label class="block mb-1 font-semibold">Anexar Documento:</label>
                        <input type="file" name="documento" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.txt" required
                            class="mb-2" />
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">Enviar</button>
                    </form>

                    <!-- Atribuir fornecedor -->
                    <label class="block mb-1 font-semibold">Atribuir fornecedor:</label>
                    <input type="text" 
                           placeholder="Buscar fornecedor por nome ou email..." 
                           class="atribuir-input w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" 
                           data-licitacao-id="<?= $lic['id'] ?>" autocomplete="off" />
                    <div class="sugestoes bg-white dark:bg-gray-700 border rounded max-h-48 overflow-auto hidden"></div>
                    <div class="msg-fornecedor text-sm mt-1"></div>
                </div>
                <a href="licitacao_detalhe.php?id=<?= $lic['id'] ?>" class="mt-4 text-blue-600 dark:text-yellow-400 hover:underline self-start">Ver detalhes</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.querySelectorAll('.atribuir-input').forEach(input => {
    const licitacaoId = input.dataset.licitacaoId;
    const sugestoesBox = input.nextElementSibling;
    const msgBox = sugestoesBox.nextElementSibling;

    input.addEventListener('input', async e => {
        const query = e.target.value.trim();
        msgBox.textContent = '';
        if (query.length < 2) {
            sugestoesBox.innerHTML = '';
            sugestoesBox.classList.add('hidden');
            return;
        }
        try {
            const res = await fetch(`fornecedores_buscar.php?q=${encodeURIComponent(query)}`);
            const data = await res.json();

            if (data.length === 0) {
                sugestoesBox.innerHTML = '<div class="p-2 text-gray-500 dark:text-gray-400">Nenhum fornecedor encontrado.</div>';
            } else {
                sugestoesBox.innerHTML = data.map(f => `
                    <div
                        class="cursor-pointer hover:bg-blue-100 dark:hover:bg-gray-600 p-2"
                        data-id="${f.id}"
                        data-nome="${f.nome}"
                    >
                        ${f.nome} (${f.usuario})
                    </div>
                `).join('');
            }
            sugestoesBox.classList.remove('hidden');

            sugestoesBox.querySelectorAll('div').forEach(div => {
                div.addEventListener('click', async () => {
                    const fornecedorId = div.dataset.id;
                    try {
                        const resp = await fetch('licitacoes.php', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                            body: new URLSearchParams({
                                acao: 'atribuir_fornecedor',
                                licitacao_id: licitacaoId,
                                fornecedor_id: fornecedorId
                            })
                        });
                        const result = await resp.json();
                        if (result.success) {
                            msgBox.textContent = 'Fornecedor atribuído com sucesso!';
                            msgBox.className = 'text-green-500';
                            input.value = '';
                            sugestoesBox.innerHTML = '';
                            sugestoesBox.classList.add('hidden');
                        } else {
                            msgBox.textContent = result.msg || 'Erro ao atribuir fornecedor';
                            msgBox.className = 'text-red-500';
                        }
                    } catch {
                        msgBox.textContent = 'Erro na requisição';
                        msgBox.className = 'text-red-500';
                    }
                });
            });

        } catch {
            sugestoesBox.innerHTML = '<div class="p-2 text-red-500">Erro ao buscar fornecedores.</div>';
            sugestoesBox.classList.remove('hidden');
        }
    });
});
</script>

<?php include '../footer.php'; ?>
