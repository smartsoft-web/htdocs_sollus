<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'conexao.php';

// Verifica se usuário é admin (ajuste conforme seu sistema)
if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

// Pega o ID da licitação via GET
$licitacao_id = intval($_GET['id'] ?? 0);
if ($licitacao_id <= 0) {
    die("Licitação inválida.");
}

// Busca dados da licitação
$stmt = $conn->prepare("SELECT id, titulo FROM licitacoes_nova WHERE id = ?");
$stmt->bind_param('i', $licitacao_id);
$stmt->execute();
$res = $stmt->get_result();
$lic = $res->fetch_assoc();

if (!$lic) {
    die("Licitação não encontrada.");
}

$erro = '';
$sucesso = '';

// Processa o upload ao submeter o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_documento = trim($_POST['titulo_documento'] ?? '');
    $fase_documento = $_POST['fase'] ?? 'Documental';

    if ($titulo_documento === '') {
        $erro = "O título do documento é obrigatório.";
    } elseif (!isset($_FILES['documento']) || $_FILES['documento']['error'] !== UPLOAD_ERR_OK) {
        $erro = "Erro no upload do arquivo.";
    } else {
        $upload_dir = __DIR__ . '/uploads/licitacoes/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $tmp_name = $_FILES['documento']['tmp_name'];
        $nome_original = $_FILES['documento']['name'];
        $ext = pathinfo($nome_original, PATHINFO_EXTENSION);
        $arquivo_nome = uniqid('doc_') . '.' . $ext;
        $destino = $upload_dir . $arquivo_nome;

        if (move_uploaded_file($tmp_name, $destino)) {
            $stmtIns = $conn->prepare("INSERT INTO licitacao_documentos (licitacao_id, arquivo, nome_original, titulo, fase, enviado_em) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmtIns->bind_param('issss', $licitacao_id, $arquivo_nome, $nome_original, $titulo_documento, $fase_documento);
            if ($stmtIns->execute()) {
                $sucesso = "Documento enviado e salvo com sucesso!";
            } else {
                $erro = "Erro ao salvar documento no banco: " . $conn->error;
                unlink($destino);
            }
            $stmtIns->close();
        } else {
            $erro = "Erro ao mover arquivo enviado.";
        }
    }
}

// Busca documentos já anexados a esta licitação
$stmtDocs = $conn->prepare("SELECT * FROM licitacao_documentos WHERE licitacao_id = ? ORDER BY enviado_em DESC");
$stmtDocs->bind_param('i', $licitacao_id);
$stmtDocs->execute();
$docs = $stmtDocs->get_result()->fetch_all(MYSQLI_ASSOC);
$stmtDocs->close();

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Enviar Documento - Licitação #<?= htmlspecialchars($lic['id']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">
    <h1 class="text-3xl font-bold mb-6">Enviar Documento - Licitação #<?= htmlspecialchars($lic['id']) ?></h1>
    <p class="mb-6 font-semibold">Título da Licitação: <?= htmlspecialchars($lic['titulo']) ?></p>

    <?php if ($erro): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($sucesso) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="mb-8 space-y-4">
        <div>
            <label for="titulo_documento" class="block font-medium mb-1">Título do Documento <span class="text-red-600">*</span></label>
            <input type="text" name="titulo_documento" id="titulo_documento" required
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div>
            <label for="fase" class="block font-medium mb-1">Fase</label>
            <select name="fase" id="fase" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="Documental">Documental</option>
                <option value="Financeira">Financeira</option>
                <option value="Outros">Outros</option>
            </select>
        </div>

        <div>
            <label for="documento" class="block font-medium mb-1">Arquivo <span class="text-red-600">*</span></label>
            <input type="file" name="documento" id="documento" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" required
                class="w-full" />
            <p class="text-xs text-gray-500 mt-1">Tipos aceitos: PDF, DOC, XLS, JPG, PNG</p>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">Enviar Documento</button>
    </form>

    <hr class="my-6" />

    <h2 class="text-2xl font-semibold mb-4">Documentos Anexados</h2>
    <?php if (count($docs) > 0): ?>
        <ul class="space-y-3">
            <?php foreach ($docs as $doc): ?>
                <li class="bg-gray-50 p-3 rounded shadow-sm flex justify-between items-center">
                    <div>
                        <a href="uploads/licitacoes/<?= rawurlencode($doc['arquivo']) ?>" target="_blank" class="text-blue-600 hover:underline font-semibold">
                            <?= htmlspecialchars($doc['titulo']) ?>
                        </a>
                        <p class="text-sm text-gray-600">Nome original: <?= htmlspecialchars($doc['nome_original']) ?></p>
                        <p class="text-sm text-gray-500 italic">Fase: <?= htmlspecialchars($doc['fase']) ?> | Enviado em: <?= date('d/m/Y H:i', strtotime($doc['enviado_em'])) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="text-gray-600 italic">Nenhum documento anexado.</p>
    <?php endif; ?>

    <p class="mt-8">
        <a href="lista_licitacoes.php" class="text-blue-600 hover:underline">&larr; Voltar para a lista de licitações</a>
    </p>
</div>

</body>
</html>
