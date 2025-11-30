<?php
session_start();
if ($_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit;
}
require '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];

if (!isset($_GET['curso_id']) || !is_numeric($_GET['curso_id'])) {
    die("Curso não informado.");
}

$curso_id = (int) $_GET['curso_id'];

$stmt = $pdo->prepare("SELECT c.* FROM cursos c 
                       JOIN curso_alunos m ON c.id = m.curso_id 
                       WHERE m.aluno_id = ? AND c.id = ?");
$stmt->execute([$usuario_id, $curso_id]);
$curso = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$curso) {
    die("Você não está matriculado neste curso ou ele não existe.");
}

$stmt = $pdo->prepare("SELECT * FROM modulos WHERE curso_id = ? ORDER BY id ASC");
$stmt->execute([$curso_id]);
$modulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($curso['titulo']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ESSENCIAL -->
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Cabeçalho -->
    <header class="bg-white shadow p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
        <h1 class="text-lg sm:text-xl font-bold text-gray-800 flex items-center">
            <i data-feather="book-open" class="w-5 h-5 mr-2"></i>
            <?= htmlspecialchars($curso['titulo']) ?>
        </h1>
        <a href="../auth/logout.php" class="flex items-center text-red-500 hover:text-red-700">
            <i data-feather="log-out" class="w-5 h-5 mr-1"></i> Sair
        </a>
    </header>

    <!-- Conteúdo Principal -->
    <main class="flex-1 p-4 max-w-4xl mx-auto w-full">
        <!-- Descrição do Curso -->
        <div class="bg-white p-4 rounded-lg shadow mb-6 text-sm sm:text-base">
            <p class="text-gray-700"><?= nl2br(htmlspecialchars($curso['descricao'])) ?></p>
        </div>

        <!-- Módulos -->
        <?php if (count($modulos) > 0): ?>
            <?php foreach ($modulos as $modulo): ?>
                <div class="bg-white rounded-lg shadow mb-4 overflow-hidden">
                    <button class="w-full text-left px-4 py-3 flex items-center justify-between bg-gray-100 hover:bg-gray-200 focus:outline-none modulo-toggle">
                        <div class="flex items-center">
                            <i data-feather="file-text" class="w-5 h-5 mr-2"></i>
                            <span class="font-semibold text-gray-800"><?= htmlspecialchars($modulo['titulo']) ?></span>
                        </div>
                        <i data-feather="chevron-down" class="w-5 h-5 transition-transform duration-200"></i>
                    </button>
                    <div class="px-4 py-3 hidden modulo-content text-gray-700 text-sm sm:text-base">
                        <?= $modulo['conteudo'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-gray-500">Este curso ainda não possui módulos cadastrados.</p>
        <?php endif; ?>

        <!-- Navegação inferior -->
        <div class="flex flex-col sm:flex-row gap-4 mt-6">
            <a href="dashboard.php" class="flex items-center text-blue-600 hover:text-blue-800 font-semibold">
                <i data-feather="arrow-left" class="w-4 h-4 mr-1"></i> Voltar
            </a>
            <a href="../auth/logout.php" class="flex items-center text-red-500 hover:text-red-700 font-semibold">
                <i data-feather="log-out" class="w-4 h-4 mr-1"></i> Sair
            </a>
        </div>
    </main>

    <!-- Scripts -->
    <script>
        feather.replace();

        const toggles = document.querySelectorAll('.modulo-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector('i[data-feather="chevron-down"]');

                content.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });
    </script>

    <style>
        .rotate-180 {
            transform: rotate(180deg);
        }
    </style>
</body>
</html>
