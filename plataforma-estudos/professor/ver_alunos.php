<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';

$usuario_id   = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['nome'] ?? 'Professor';

// Dados do professor (opcional, caso queira usar foto/nome etc.)
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Param curso
$curso_id = (isset($_GET['curso_id']) && is_numeric($_GET['curso_id'])) ? (int)$_GET['curso_id'] : null;

if ($curso_id) {
    // Curso precisa pertencer ao professor logado
    $stmt = $pdo->prepare("SELECT * FROM cursos WHERE id = ? AND professor_id = ?");
    $stmt->execute([$curso_id, $usuario_id]);
    $curso = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$curso) {
        die("Curso não encontrado ou não pertence a você.");
    }

    // Alunos do curso
    $stmt = $pdo->prepare("
        SELECT u.id, u.nome, u.email, u.cpf, u.foto_perfil
        FROM curso_alunos ca
        JOIN usuarios u ON u.id = ca.aluno_id
        WHERE ca.curso_id = ?
        ORDER BY u.nome ASC
    ");
    $stmt->execute([$curso_id]);
    $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_alunos = count($alunos);
} else {
    // Lista cursos do professor com contagem de alunos (LEFT JOIN para incluir cursos vazios)
    $stmt = $pdo->prepare("
        SELECT c.id, c.titulo, c.descricao, 
               COUNT(ca.aluno_id) AS total_alunos
        FROM cursos c
        LEFT JOIN curso_alunos ca ON ca.curso_id = c.id
        WHERE c.professor_id = ?
        GROUP BY c.id
        ORDER BY c.criado_em DESC, c.titulo ASC
    ");
    $stmt->execute([$usuario_id]);
    $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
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
                <?php if (!$curso_id): ?>
                    <!-- Título + busca -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <i data-feather="book-open" class="w-5 h-5 mr-2"></i> Meus Cursos
                        </h2>
                        <div class="relative">
                            <input id="buscaCursos" type="text" placeholder="Buscar curso..." 
                                   class="w-full sm:w-72 rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 pl-10">
                            <i data-feather="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        </div>
                    </div>

                    <!-- Grid responsiva de cursos -->
                    <div id="gridCursos" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <?php if (!empty($cursos)): ?>
                            <?php foreach ($cursos as $c): ?>
                                <article class="curso-card p-4 bg-gray-50 border rounded-xl hover:shadow-md transition" data-titulo="<?php echo htmlspecialchars(mb_strtolower($c['titulo'])); ?>">
                                    <h3 class="font-bold text-gray-900 leading-snug line-clamp-2"><?php echo htmlspecialchars($c['titulo']); ?></h3>
                                    <?php if (!empty($c['descricao'])): ?>
                                        <p class="text-gray-600 text-sm mt-1 line-clamp-3"><?php echo htmlspecialchars($c['descricao']); ?></p>
                                    <?php endif; ?>
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="inline-flex items-center text-xs px-2 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                            <i data-feather="users" class="w-4 h-4 mr-1"></i>
                                            <?php echo (int)$c['total_alunos']; ?> aluno(s)
                                        </span>
                                        <a href="ver_alunos.php?curso_id=<?php echo $c['id']; ?>" 
                                           class="inline-flex items-center bg-blue-600 text-white text-sm px-3 py-2 rounded-lg hover:bg-blue-700">
                                            Ver alunos <i data-feather="arrow-right" class="w-4 h-4 ml-2"></i>
                                        </a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-full">
                                <div class="p-4 rounded-lg border bg-yellow-50 text-yellow-800">
                                    Você ainda não possui cursos cadastrados.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <!-- Cabeçalho do curso -->
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                            <i data-feather="users" class="w-5 h-5 mr-2"></i>
                            Alunos do Curso: <?php echo htmlspecialchars($curso['titulo']); ?>
                        </h2>
                        <a href="ver_alunos.php" 
                           class="inline-flex items-center px-3 py-2 rounded-lg bg-gray-700 text-white hover:bg-gray-800">
                           <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Voltar aos Cursos
                        </a>
                    </div>

                    <?php if (!empty($curso['descricao'])): ?>
                        <p class="text-gray-600 text-sm mb-4"><?php echo nl2br(htmlspecialchars($curso['descricao'])); ?></p>
                    <?php endif; ?>

                    <div class="mb-4">
                        <span class="inline-flex items-center text-xs px-2 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                            <i data-feather="user-check" class="w-4 h-4 mr-1"></i>
                            Total de alunos: <?php echo (int)$total_alunos; ?>
                        </span>
                    </div>

                    <?php if ($total_alunos > 0): ?>
                        <!-- Cards (mobile) -->
                        <div class="grid gap-3 sm:hidden">
                            <?php foreach ($alunos as $al): ?>
                                <div class="flex items-center p-3 bg-gray-50 border rounded-xl">
                                    <?php if (!empty($al['foto_perfil'])): ?>
                                        <img src="../uploads/<?php echo htmlspecialchars($al['foto_perfil']); ?>" 
                                             alt="Foto de <?php echo htmlspecialchars($al['nome']); ?>" 
                                             class="w-12 h-12 rounded-full object-cover mr-3 border">
                                    <?php else: ?>
                                        <div class="w-12 h-12 mr-3 rounded-full bg-gray-300 flex items-center justify-center">
                                            <i data-feather="user" class="w-6 h-6 text-gray-600"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 truncate"><?php echo htmlspecialchars($al['nome']); ?></p>
                                        <p class="text-sm text-gray-600 truncate"><?php echo htmlspecialchars($al['email']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Tabela (desktop) -->
                        <div class="hidden sm:block">
                            <div class="overflow-x-auto">
                                <table class="min-w-full border-separate border-spacing-0">
                                    <thead>
                                        <tr class="text-left text-gray-600 text-sm">
                                            <th class="py-3 pr-3 border-b">Aluno</th>
                                            <th class="py-3 px-3 border-b">Email</th>
                                            <th class="py-3 px-3 border-b">CPF</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-sm">
                                        <?php foreach ($alunos as $al): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-3 pr-3 border-b">
                                                    <div class="flex items-center">
                                                        <?php if (!empty($al['foto_perfil'])): ?>
                                                            <img src="../uploads/<?php echo htmlspecialchars($al['foto_perfil']); ?>" 
                                                                 alt="Foto de <?php echo htmlspecialchars($al['nome']); ?>" 
                                                                 class="w-9 h-9 rounded-full object-cover mr-3 border">
                                                        <?php else: ?>
                                                            <div class="w-9 h-9 mr-3 rounded-full bg-gray-300 flex items-center justify-center">
                                                                <i data-feather="user" class="w-5 h-5 text-gray-600"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                        <span class="font-medium text-gray-900"><?php echo htmlspecialchars($al['nome']); ?></span>
                                                    </div>
                                                </td>
                                                <td class="py-3 px-3 border-b text-gray-700"><?php echo htmlspecialchars($al['email']); ?></td>
                                                <td class="py-3 px-3 border-b text-gray-700"><?php echo htmlspecialchars($al['cpf'] ?? ''); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-4 rounded-lg border bg-yellow-50 text-yellow-800">
                            Nenhum aluno matriculado neste curso.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>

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
