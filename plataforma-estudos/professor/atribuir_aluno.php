<?php
session_start();
require_once '../config/db.php';

// Verifica login e tipo de usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];
$mensagem = '';

// --- Atribuir aluno ao curso ---
if (isset($_POST['atribuir'])) {
    $curso_id = (int) $_POST['curso_id'];
    $aluno_id = (int) $_POST['aluno_id'];

    // Confere se o curso pertence ao professor
    $stmt = $pdo->prepare("SELECT id FROM cursos WHERE id = ? AND professor_id = ?");
    $stmt->execute([$curso_id, $professor_id]);
    $curso = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($curso) {
        // Insere a relação, evita duplicidade
        $stmt = $pdo->prepare("INSERT IGNORE INTO curso_alunos (curso_id, aluno_id) VALUES (?, ?)");
        $stmt->execute([$curso_id, $aluno_id]);
        $mensagem = "Aluno atribuído com sucesso!";
    } else {
        $mensagem = "Curso inválido ou não pertence a você.";
    }
}

// --- Listar cursos do professor ---
$stmt = $pdo->prepare("SELECT id, titulo FROM cursos WHERE professor_id = ?");
$stmt->execute([$professor_id]);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Listar alunos ---
$stmt = $pdo->prepare("SELECT id, nome, email FROM usuarios WHERE tipo = 'aluno' ORDER BY nome");
$stmt->execute();
$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title><?php echo $curso_id ? "Alunos do Curso" : "Meus Cursos"; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white sticky top-0 z-40 shadow p-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <!-- Botão hambúrguer (mobile) -->
            <button id="btnOpenSidebar" class="md:hidden inline-flex items-center justify-center p-2 rounded border border-gray-200 hover:bg-gray-50">
                <i data-feather="menu" class="w-5 h-5"></i>
            </button>
            <h1 class="text-lg sm:text-xl font-bold text-gray-800">
                Bem-vindo, <?php echo htmlspecialchars($usuario_nome); ?>
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="javascript:history.back()" 
               class="hidden sm:inline-flex items-center bg-gray-200 text-gray-700 px-3 py-2 rounded hover:bg-gray-300 transition">
                <i data-feather="arrow-left" class="w-5 h-5 mr-2"></i> Voltar
            </a>
        </div>
    </header>

    <!-- Wrapper -->
    <div class="flex-1 flex">

        <!-- Sidebar (desktop) -->
        <aside class="hidden md:flex md:flex-col md:w-72 bg-white shadow-lg border-r">
            <div class="p-4">
                <h2 class="font-semibold mb-3 text-gray-800 flex items-center">
                    <i data-feather="settings" class="w-5 h-5 mr-2"></i> Menu do Professor
                </h2>
                <nav>
                    <ul class="space-y-2">
                        <li>
                            <a href="cursos.php" class="flex items-center text-gray-700 hover:text-blue-600">
                                <i data-feather="book" class="w-5 h-5 mr-2"></i> Gerenciar Cursos
                            </a>
                        </li>
                        <li>
                            <a href="atribuir_aluno.php" class="flex items-center text-gray-700 hover:text-blue-600">
                                <i data-feather="user-plus" class="w-5 h-5 mr-2"></i> Atribuir Alunos
                            </a>
                        </li>
                        <li>
                            <a href="ver_alunos.php" class="flex items-center <?php echo $curso_id ? 'text-gray-700' : 'text-blue-600 font-semibold'; ?> hover:text-blue-600">
                                <i data-feather="users" class="w-5 h-5 mr-2"></i> Ver Alunos
                            </a>
                        </li>
                    </ul>
                </nav>
                <hr class="my-4">
                <a href="perfil.php" class="flex items-center text-gray-700 hover:text-blue-600">
                    <i data-feather="user" class="w-5 h-5 mr-2"></i> Meu Perfil
                </a>
            </div>
        </aside>

        <!-- Sidebar Mobile Off-canvas -->
        <div id="sidebarMobile" class="fixed inset-0 z-50 hidden">
            <!-- overlay -->
            <div id="sidebarOverlay" class="absolute inset-0 bg-black/40"></div>
            <!-- drawer -->
            <aside class="absolute left-0 top-0 h-full w-80 max-w-[85%] bg-white shadow-xl p-4 overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-gray-800 flex items-center">
                        <i data-feather="settings" class="w-5 h-5 mr-2"></i> Menu do Professor
                    </h2>
                    <button id="btnCloseSidebar" class="p-2 rounded hover:bg-gray-100">
                        <i data-feather="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <nav>
                    <ul class="space-y-2">
                        <li>
                            <a href="cursos.php" class="flex items-center text-gray-700 hover:text-blue-600">
                                <i data-feather="book" class="w-5 h-5 mr-2"></i> Gerenciar Cursos
                            </a>
                        </li>
                        <li>
                            <a href="atribuir_aluno.php" class="flex items-center text-gray-700 hover:text-blue-600">
                                <i data-feather="user-plus" class="w-5 h-5 mr-2"></i> Atribuir Alunos
                            </a>
                        </li>
                        <li>
                            <a href="ver_alunos.php" class="flex items-center <?php echo $curso_id ? 'text-gray-700' : 'text-blue-600 font-semibold'; ?> hover:text-blue-600">
                                <i data-feather="users" class="w-5 h-5 mr-2"></i> Ver Alunos
                            </a>
                        </li>
                        <hr class="my-4">
                        <li>
                            <a href="perfil.php" class="flex items-center text-gray-700 hover:text-blue-600">
                                <i data-feather="user" class="w-5 h-5 mr-2"></i> Meu Perfil
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>
        </div>

        <!-- Conteúdo -->
        <main class="flex-1 p-4 md:p-6">
            <section class="bg-white rounded-xl shadow p-4 sm:p-6">

<!-- CONTEÚDO PRINCIPAL -->
<main class="max-w-3xl mx-auto mt-28 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-lg rounded-xl p-6">
        <div class="flex items-start justify-between">
            <h2 class="text-2xl font-semibold text-gray-700">Atribuir Aluno a Curso</h2>
        </div>

        <?php if (!empty($mensagem)): ?>
            <div class="mt-4 p-3 mb-4 text-green-800 bg-green-100 border border-green-300 rounded-lg">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="aluno_id" class="block text-sm font-medium text-gray-600 mb-1">Selecione o Aluno</label>
                <select id="aluno_id" name="aluno_id" required class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300">
                    <option value="">-- Selecione --</option>
                    <?php foreach ($alunos as $aluno): ?>
                        <option value="<?= $aluno['id'] ?>"><?= htmlspecialchars($aluno['nome']) ?> (<?= htmlspecialchars($aluno['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="curso_id" class="block text-sm font-medium text-gray-600 mb-1">Selecione o Curso</label>
                <select id="curso_id" name="curso_id" required class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-300">
                    <option value="">-- Selecione --</option>
                    <?php foreach ($cursos as $curso): ?>
                        <option value="<?= $curso['id'] ?>"><?= htmlspecialchars($curso['titulo']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <button type="submit" name="atribuir" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Atribuir Aluno</button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <a href="cursos.php" class="text-blue-600 hover:underline">⬅ Voltar aos Cursos</a>
        </div>
    </div>
</main>

    <script>
        feather.replace();

        // Sidebar mobile
        const btnOpen  = document.getElementById('btnOpenSidebar');
        const btnClose = document.getElementById('btnCloseSidebar');
        const drawer   = document.getElementById('sidebarMobile');
        const overlay  = document.getElementById('sidebarOverlay');

        function openSidebar() { drawer.classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
        function closeSidebar() { drawer.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }

        if (btnOpen)  btnOpen.addEventListener('click', openSidebar);
        if (btnClose) btnClose.addEventListener('click', closeSidebar);
        if (overlay)  overlay.addEventListener('click', closeSidebar);

        // Filtro de cursos (client-side)
        const busca = document.getElementById('buscaCursos');
        const grid  = document.getElementById('gridCursos');
        if (busca && grid) {
            busca.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                grid.querySelectorAll('.curso-card').forEach(card => {
                    const titulo = card.getAttribute('data-titulo') || '';
                    card.style.display = titulo.includes(q) ? '' : 'none';
                });
            });
        }
    </script>

</body>
</html>