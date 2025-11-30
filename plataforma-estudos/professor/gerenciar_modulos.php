<?php
session_start();
require_once '../config/db.php';

// Verifica login e tipo de usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];

// Verifica curso
if (!isset($_GET['curso_id']) || !is_numeric($_GET['curso_id'])) {
    die("Curso não informado.");
}

$curso_id = (int) $_GET['curso_id'];

// Confere se o curso pertence ao professor
$stmt = $pdo->prepare("SELECT * FROM cursos WHERE id = ? AND professor_id = ?");
$stmt->execute([$curso_id, $professor_id]);
$curso = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$curso) {
    die("Curso não encontrado ou você não tem permissão.");
}

// --- Ações ---
// Adicionar módulo
if (isset($_POST['adicionar'])) {
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['conteudo']);

    $stmt = $pdo->prepare("INSERT INTO modulos (curso_id, titulo, conteudo) VALUES (?, ?, ?)");
    $stmt->execute([$curso_id, $titulo, $conteudo]);

    header("Location: gerenciar_modulos.php?curso_id=$curso_id");
    exit;
}

// Editar módulo
if (isset($_POST['editar'])) {
    $id = (int) $_POST['id'];
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['conteudo']);

    $stmt = $pdo->prepare("UPDATE modulos SET titulo = ?, conteudo = ? WHERE id = ? AND curso_id = ?");
    $stmt->execute([$titulo, $conteudo, $id, $curso_id]);

    header("Location: gerenciar_modulos.php?curso_id=$curso_id");
    exit;
}

// Excluir módulo
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $id = (int) $_GET['excluir'];

    $stmt = $pdo->prepare("DELETE FROM modulos WHERE id = ? AND curso_id = ?");
    $stmt->execute([$id, $curso_id]);

    header("Location: gerenciar_modulos.php?curso_id=$curso_id");
    exit;
}

// Listar módulos
$stmt = $pdo->prepare("SELECT * FROM modulos WHERE curso_id = ?");
$stmt->execute([$curso_id]);
$modulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Módulos - <?= htmlspecialchars($curso['titulo']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.286.0/dist/lucide.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Gerenciar Módulos do Curso: <?= htmlspecialchars($curso['titulo']) ?></h1>

        <!-- Adicionar Módulo -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-semibold mb-4">Adicionar Novo Módulo</h2>
            <form method="POST">
                <input type="text" name="titulo" placeholder="Título do Módulo" required class="w-full p-2 mb-4 border rounded">
                <textarea name="conteudo" id="editor_add" placeholder="Conteúdo do Módulo"></textarea>
                <button type="submit" name="adicionar" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 flex items-center">
                    <i data-lucide="plus" class="mr-2"></i> Adicionar
                </button>
            </form>
        </div>

        <!-- Lista de Módulos -->
        <h2 class="text-2xl font-semibold mb-4">Módulos Existentes</h2>
        <?php if(count($modulos) > 0): ?>
            <?php foreach($modulos as $modulo): ?>
                <div class="bg-white p-6 rounded-lg shadow mb-4">
                    <h3 class="text-lg font-bold mb-2"><?= htmlspecialchars($modulo['titulo']) ?></h3>
                    <div class="prose mb-4">
                        <?= $modulo['conteudo'] ?>
                    </div>
                    <details class="mb-2">
                        <summary class="cursor-pointer font-semibold">Editar Módulo</summary>
                        <form method="POST" class="mt-2">
                            <input type="hidden" name="id" value="<?= $modulo['id'] ?>">
                            <input type="text" name="titulo" value="<?= htmlspecialchars($modulo['titulo']) ?>" required class="w-full p-2 mb-2 border rounded">
                            <textarea name="conteudo" id="editor_<?= $modulo['id'] ?>"><?= $modulo['conteudo'] ?></textarea>
                            <button type="submit" name="editar" class="mt-2 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 flex items-center">
                                <i data-lucide="save" class="mr-2"></i> Salvar
                            </button>
                        </form>
                    </details>
                    <a href="gerenciar_modulos.php?curso_id=<?= $curso_id ?>&excluir=<?= $modulo['id'] ?>" onclick="return confirm('Excluir este módulo?')" class="text-red-600 hover:underline flex items-center">
                        <i data-lucide="trash-2" class="mr-2"></i> Excluir
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-gray-600">Nenhum módulo cadastrado ainda.</p>
        <?php endif; ?>

        <a href="cursos.php" class="inline-block mt-6 px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 flex items-center">
            <i data-lucide="arrow-left" class="mr-2"></i> Voltar aos Cursos
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Inicializa o CKEditor para o add
            ClassicEditor.create(document.querySelector('#editor_add'), {
                toolbar: ['bold','italic','underline','fontSize','link','imageUpload','undo','redo']
            }).catch(error => { console.error(error); });

            // Inicializa CKEditor para cada módulo existente
            <?php foreach($modulos as $modulo): ?>
                ClassicEditor.create(document.querySelector('#editor_<?= $modulo['id'] ?>'), {
                    toolbar: ['bold','italic','underline','fontSize','link','imageUpload','undo','redo']
                }).catch(error => { console.error(error); });
            <?php endforeach; ?>

            lucide.createIcons();
        });
    </script>
</body>
</html>
