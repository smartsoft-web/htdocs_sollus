<?php
session_start();
include 'conexao.php';

// Configurações
$uploadDir = 'uploads/';

// Adicionar documento
if (isset($_POST['acao']) && $_POST['acao'] === 'adicionar') {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $arquivo = $_FILES['arquivo'];

    if ($arquivo['error'] === 0 && strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION)) === 'pdf') {
        $nomeArquivo = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $arquivo['name']);
        move_uploaded_file($arquivo['tmp_name'], $uploadDir . $nomeArquivo);

        $stmt = $conn->prepare("INSERT INTO transparencia (titulo, descricao, arquivo, data_upload) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $titulo, $descricao, $nomeArquivo);
        $stmt->execute();
        $_SESSION['msg_sucesso'] = "Documento adicionado com sucesso!";
    } else {
        $_SESSION['msg_erro'] = "Erro: envie um arquivo PDF válido.";
    }
    header("Location: painel_transparencia.php");
    exit;
}

// Editar documento
if (isset($_POST['acao']) && $_POST['acao'] === 'editar') {
    $id = intval($_POST['id']);
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);

    $stmt = $conn->prepare("UPDATE transparencia SET titulo=?, descricao=? WHERE id=?");
    $stmt->bind_param("ssi", $titulo, $descricao, $id);
    $stmt->execute();
    $_SESSION['msg_sucesso'] = "Documento atualizado!";
    header("Location: painel_transparencia.php");
    exit;
}

// Excluir documento
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $res = $conn->query("SELECT arquivo FROM transparencia WHERE id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        if (file_exists($uploadDir . $row['arquivo'])) {
            unlink($uploadDir . $row['arquivo']);
        }
    }
    $conn->query("DELETE FROM transparencia WHERE id=$id");
    $_SESSION['msg_sucesso'] = "Documento excluído!";
    header("Location: painel_transparencia.php");
    exit;
}

// Buscar documentos
$arquivos = $conn->query("SELECT * FROM transparencia ORDER BY data_upload DESC");

include 'header.php';
?>

<section class="min-h-screen bg-gray-100 dark:bg-gray-900 p-8 pt-24">

    <div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Gerenciar Transparência</h1>

        <!-- Mensagens -->
        <?php if (!empty($_SESSION['msg_sucesso'])): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4"><?= $_SESSION['msg_sucesso']; unset($_SESSION['msg_sucesso']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['msg_erro'])): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= $_SESSION['msg_erro']; unset($_SESSION['msg_erro']); ?></div>
        <?php endif; ?>

        <!-- Formulário adicionar -->
        <form action="" method="POST" enctype="multipart/form-data" class="mb-6 space-y-4">
            <input type="hidden" name="acao" value="adicionar">
            <div>
                <label class="block mb-1 text-gray-700 dark:text-gray-300">Título</label>
                <input type="text" name="titulo" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block mb-1 text-gray-700 dark:text-gray-300">Descrição</label>
                <textarea name="descricao" rows="2" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:text-white"></textarea>
            </div>
            <div>
                <label class="block mb-1 text-gray-700 dark:text-gray-300">Arquivo PDF</label>
                <input type="file" name="arquivo" accept="application/pdf" required class="w-full">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Adicionar Documento</button>
        </form>

        <!-- Lista de documentos -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white">
                        <th class="p-3">Título</th>
                        <th class="p-3">Descrição</th>
                        <th class="p-3">Data</th>
                        <th class="p-3 text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($doc = $arquivos->fetch_assoc()): ?>
                        <tr class="border-b dark:border-gray-700">
                            <td class="p-3"><?= htmlspecialchars($doc['titulo']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($doc['descricao']) ?></td>
                            <td class="p-3"><?= date("d/m/Y H:i", strtotime($doc['data_upload'])) ?></td>
                            <td class="p-3 flex justify-center gap-2">
                                <!-- Editar -->
                                <form action="" method="POST" class="flex gap-2">
                                    <input type="hidden" name="acao" value="editar">
                                    <input type="hidden" name="id" value="<?= $doc['id'] ?>">
                                    <input type="text" name="titulo" value="<?= htmlspecialchars($doc['titulo']) ?>" class="px-2 py-1 border rounded text-sm">
                                    <input type="text" name="descricao" value="<?= htmlspecialchars($doc['descricao']) ?>" class="px-2 py-1 border rounded text-sm">
                                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-sm">Salvar</button>
                                </form>
                                <!-- Excluir -->
                                <a href="?excluir=<?= $doc['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')" class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm">Excluir</a>
                                <!-- Visualizar -->
                                <a href="uploads/<?= urlencode($doc['arquivo']) ?>" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-2 py-1 rounded text-sm">Abrir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
