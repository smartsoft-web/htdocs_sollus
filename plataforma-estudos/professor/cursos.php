<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];

// Adicionar curso
if (isset($_POST['adicionar'])) {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $stmt = $pdo->prepare("INSERT INTO cursos (titulo, descricao, professor_id) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $descricao, $professor_id]);
    header("Location: cursos.php");
    exit;
}

// Editar curso
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $stmt = $pdo->prepare("UPDATE cursos SET titulo = ?, descricao = ? WHERE id = ? AND professor_id = ?");
    $stmt->execute([$titulo, $descricao, $id, $professor_id]);
    header("Location: cursos.php");
    exit;
}

// Excluir curso
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    $stmt = $pdo->prepare("DELETE FROM cursos WHERE id = ? AND professor_id = ?");
    $stmt->execute([$id, $professor_id]);
    header("Location: cursos.php");
    exit;
}

// Listar cursos
$stmt = $pdo->prepare("SELECT * FROM cursos WHERE professor_id = ?");
$stmt->execute([$professor_id]);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Cursos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
        <h1 class="text-xl font-bold text-gray-800 flex items-center">
            <i data-feather="book" class="w-5 h-5 mr-2"></i> Gerenciar Cursos
        </h1>
        <a href="dashboard.php" class="flex items-center text-blue-600 hover:text-blue-800 font-semibold">
            <i data-feather="arrow-left" class="w-5 h-5 mr-1"></i> Voltar
        </a>
    </header>

    <!-- Conteúdo principal -->
    <main class="flex-1 p-4 max-w-6xl w-full mx-auto space-y-6">

        <!-- Formulário de novo curso -->
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-3 flex items-center">
                <i data-feather="plus-circle" class="w-5 h-5 mr-2"></i> Adicionar Novo Curso
            </h2>
            <form method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="titulo" placeholder="Título do Curso" required class="p-2 border rounded w-full">
                <textarea name="descricao" placeholder="Descrição do Curso" class="p-2 border rounded w-full sm:col-span-2"></textarea>
                <button type="submit" name="adicionar" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center justify-center sm:col-span-2">
                    <i data-feather="save" class="w-4 h-4 mr-1"></i> Adicionar
                </button>
            </form>
        </div>

        <!-- Lista de cursos -->
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-4 flex items-center">
                <i data-feather="list" class="w-5 h-5 mr-2"></i> Meus Cursos
            </h2>

            <?php if (count($cursos) > 0): ?>
                <div class="space-y-4">
                    <?php foreach ($cursos as $curso): ?>
                        <div class="border rounded-lg p-4 bg-gray-50 shadow-sm flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <form method="POST" class="flex-1 flex flex-col gap-3">
                                <input type="hidden" name="id" value="<?= $curso['id'] ?>">
                                <input type="text" name="titulo" value="<?= htmlspecialchars($curso['titulo']) ?>" required class="p-2 border rounded w-full">
                                <textarea name="descricao" class="p-2 border rounded w-full"><?= htmlspecialchars($curso['descricao']) ?></textarea>
                                <button type="submit" name="editar" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 flex items-center w-full sm:w-auto">
                                    <i data-feather="edit" class="w-4 h-4 mr-1"></i> Salvar
                                </button>
                            </form>

                            <!-- Botões de ação -->
                            <div class="flex flex-col gap-2 md:ml-6 w-full md:w-auto">
                                <a href="gerenciar_modulos.php?curso_id=<?= $curso['id'] ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center justify-center">
                                    <i data-feather="layers" class="w-4 h-4 mr-1"></i> Módulos
                                </a>
                                <a href="cursos.php?excluir=<?= $curso['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este curso?')" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 flex items-center justify-center">
                                    <i data-feather="trash-2" class="w-4 h-4 mr-1"></i> Excluir
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500">Nenhum curso cadastrado ainda.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        feather.replace();
    </script>
</body>
</html>
