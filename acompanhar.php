<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$licitacao_id = intval($_GET['licitacao_id'] ?? 0);

if ($licitacao_id <= 0) {
    echo "<p class='text-red-600 font-bold text-center mt-10'>Licitação inválida.</p>";
    exit;
}

// Verifica se o fornecedor está aprovado na licitacao_fornecedor
$stmt = $conn->prepare("SELECT * FROM licitacao_fornecedor WHERE fornecedor_id = ? AND licitacao_id = ?");
$stmt->bind_param("ii", $usuario_id, $licitacao_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<p class='text-red-600 font-bold text-center mt-10'>Você não está aprovado para acompanhar esta licitação.</p>";
    exit;
}

// Busca dados da licitação
$stmt = $conn->prepare("SELECT * FROM licitacoes WHERE id = ?");
$stmt->bind_param("i", $licitacao_id);
$stmt->execute();
$licitacao = $stmt->get_result()->fetch_assoc();

if (!$licitacao) {
    echo "<p class='text-red-600 font-bold text-center mt-10'>Licitação não encontrada.</p>";
    exit;
}

include 'header.php';

// Upload do documento
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_documento'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $arquivo = $_FILES['arquivo'] ?? null;

    if (empty($titulo) || !$arquivo || $arquivo['error'] !== UPLOAD_ERR_OK) {
        echo "<p class='text-red-600 font-semibold'>Erro no envio do documento. Preencha todos os campos corretamente.</p>";
    } else {
        $extensoes_permitidas = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'odt'];
        $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $extensoes_permitidas)) {
            echo "<p class='text-red-600 font-semibold'>Tipo de arquivo não permitido. Aceitamos PDF, Word, Excel, PowerPoint, TXT, ODT.</p>";
        } else {
            $pasta_upload = 'uploads/documentos_licitacoes/';
            if (!is_dir($pasta_upload)) {
                mkdir($pasta_upload, 0755, true);
            }

            $nome_arquivo = uniqid() . '.' . $ext;
            $caminho_arquivo = $pasta_upload . $nome_arquivo;

            if (move_uploaded_file($arquivo['tmp_name'], $caminho_arquivo)) {
                $insert = $conn->prepare("INSERT INTO licitacoes_documentos_fornecedores (licitacao_id, fornecedor_id, titulo, arquivo) VALUES (?, ?, ?, ?)");
                $insert->bind_param("iiss", $licitacao_id, $usuario_id, $titulo, $nome_arquivo);
                $insert->execute();

                echo "<p class='text-green-600 font-semibold'>Documento enviado com sucesso.</p>";
            } else {
                echo "<p class='text-red-600 font-semibold'>Erro ao salvar o arquivo.</p>";
            }
        }
    }
}
?>

<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow mt-20">


    <h2 class="text-3xl font-bold mb-4 text-gray-800"><?= htmlspecialchars($licitacao['titulo']) ?></h2>
    <p class="mb-2 whitespace-pre-line"><?= nl2br(htmlspecialchars($licitacao['descricao'])) ?></p>
    <p class="text-sm text-gray-600 mb-6">
        <strong>Data de abertura:</strong> <?= date("d/m/Y", strtotime($licitacao['data_abertura'])) ?><br>
        <strong>Data de fechamento:</strong> <?= date("d/m/Y", strtotime($licitacao['data_fechamento'])) ?><br>
        <strong>Fase:</strong> <?= htmlspecialchars($licitacao['fase']) ?>
    </p>

    <?php if (strtolower($licitacao['fase']) === 'documental'): ?>
        <section class="mb-8">
            <h3 class="text-xl font-semibold mb-3">Enviar Documento</h3>
            <form method="POST" enctype="multipart/form-data" class="space-y-4 bg-gray-100 p-4 rounded">
                <div>
                    <label for="titulo" class="block font-medium mb-1">Título do Documento:</label>
                    <input type="text" id="titulo" name="titulo" required
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                    <label for="arquivo" class="block font-medium mb-1">Arquivo (PDF, Word, Excel, etc):</label>
                    <input type="file" id="arquivo" name="arquivo" required
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.odt"
                        class="w-full" />
                </div>
                <button type="submit" name="upload_documento" 
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    Enviar Documento
                </button>
            </form>
        </section>
    <?php endif; ?>

    <section>
        <h3 class="text-xl font-semibold mb-3">Documentos Enviados</h3>
        <?php
        $stmt_docs = $conn->prepare("SELECT * FROM licitacoes_documentos_fornecedores WHERE licitacao_id = ? AND fornecedor_id = ? ORDER BY enviado_em DESC");
        $stmt_docs->bind_param("ii", $licitacao_id, $usuario_id);
        $stmt_docs->execute();
        $docs = $stmt_docs->get_result();

        if ($docs->num_rows === 0):
        ?>
            <p class="text-gray-600">Nenhum documento enviado até o momento.</p>
        <?php else: ?>
            <table class="w-full border-collapse border border-gray-300 text-left">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-300 px-3 py-2">Título</th>
                        <th class="border border-gray-300 px-3 py-2">Arquivo</th>
                        <th class="border border-gray-300 px-3 py-2">Enviado em</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($doc = $docs->fetch_assoc()): ?>
                    <tr>
                        <td class="border border-gray-300 px-3 py-2"><?= htmlspecialchars($doc['titulo']) ?></td>
                        <td class="border border-gray-300 px-3 py-2">
                            <a href="uploads/documentos_licitacoes/<?= htmlspecialchars($doc['arquivo']) ?>" target="_blank" class="text-blue-600 underline">
                                Ver/Download
                            </a>
                        </td>
                        <td class="border border-gray-300 px-3 py-2"><?= date("d/m/Y H:i", strtotime($doc['enviado_em'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</div>

<?php include 'footer.php'; ?>
