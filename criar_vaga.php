<?php
session_start();
include 'conexao.php';
$title = "Criar Nova Vaga";
include 'header.php';

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("<div class='text-red-600 text-center font-semibold'>Acesso negado.</div>");
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prazo = $_POST['prazo'];

    if (empty($titulo) || empty($descricao) || empty($prazo)) {
        $mensagem = "Preencha todos os campos.";
    } else {
        $stmt = $conn->prepare("INSERT INTO vagas (titulo, descricao, prazo, data_criacao) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $titulo, $descricao, $prazo);
        if ($stmt->execute()) {
            $vaga_id = $stmt->insert_id;

            if (!empty($_FILES['documentos']['name'][0])) {
                $uploadsDir = "uploads/vagas/$vaga_id/";
                if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0777, true);

                foreach ($_FILES['documentos']['name'] as $i => $name) {
                    $tmp = $_FILES['documentos']['tmp_name'][$i];
                    $destino = $uploadsDir . basename($name);
                    move_uploaded_file($tmp, $destino);
                }
            }

            $mensagem = "Vaga cadastrada com sucesso!";
        } else {
            $mensagem = "Erro ao cadastrar vaga.";
        }
        $stmt->close();
    }
}
?>

<div class="max-w-3xl mx-auto mt-6 px-4">
    <h2 class="text-2xl font-bold mb-4">Criar Nova Vaga</h2>

    <?php if (!empty($mensagem)): ?>
        <div class="mb-4 p-3 rounded bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100 shadow">
            <?= $mensagem ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow space-y-6">
        <div>
            <label class="block mb-1 font-semibold">Título da Vaga</label>
            <input type="text" name="titulo" required class="w-full border border-gray-300 p-3 rounded dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-semibold">Descrição</label>
            <textarea name="descricao" rows="4" required class="w-full border border-gray-300 p-3 rounded dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div>
            <label class="block mb-1 font-semibold">Prazo Final</label>
            <input type="date" name="prazo" required class="w-full border border-gray-300 p-3 rounded dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-semibold">Anexar Documentos</label>
            <input type="file" name="documentos[]" multiple class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-100 file:text-blue-800 hover:file:bg-blue-200">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow">
                Cadastrar Vaga
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
