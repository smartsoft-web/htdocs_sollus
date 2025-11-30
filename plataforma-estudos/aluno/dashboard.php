<?php
session_start();
if ($_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit;
}
require '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['nome'] ?? 'Aluno';

// Cursos do aluno
$sql = "SELECT c.* FROM cursos c 
        JOIN curso_alunos m ON c.id = m.curso_id 
        WHERE m.aluno_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard do Aluno</title>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Importante! -->

    <script>
        function carregarChat() {
            fetch('chat_get.php')
            .then(response => response.text())
            .then(data => {
                const chat = document.getElementById('chat');
                chat.innerHTML = data;
                chat.scrollTop = chat.scrollHeight;
            });
        }

        function enviarMensagem() {
            let msg = document.getElementById('mensagem').value;
            if (msg.trim() === '') return;
            fetch('chat_post.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'mensagem=' + encodeURIComponent(msg)
            }).then(() => {
                document.getElementById('mensagem').value = '';
                carregarChat();
            });
        }

        setInterval(carregarChat, 3000);
        window.onload = carregarChat;
    </script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
        <h1 class="text-lg sm:text-xl font-bold text-gray-800">Bem-vindo, <?= htmlspecialchars($usuario_nome) ?></h1>
        <a href="../auth/logout.php" class="flex items-center text-red-500 hover:text-red-700">
            <i data-feather="log-out" class="w-5 h-5 mr-1"></i> Sair
        </a>
    </header>

    <!-- Main Layout -->
    <main class="flex-1 p-4 flex flex-col md:flex-row gap-6">
        
        <!-- Menu lateral -->
<nav class="bg-white shadow rounded-lg p-4 md:w-64">
    <h2 class="font-semibold mb-3 text-gray-800 flex items-center">
        <i data-feather="book-open" class="w-5 h-5 mr-2"></i> Meus Cursos
    </h2>
    <ul class="space-y-2">
        <?php if (count($cursos) > 0): ?>
            <?php foreach ($cursos as $curso): ?>
                <li>
                    <a href="ver_curso.php?curso_id=<?= $curso['id'] ?>" class="flex items-center text-gray-700 hover:text-blue-600">
                        <i data-feather="play-circle" class="w-4 h-4 mr-2"></i>
                        <?= htmlspecialchars($curso['titulo']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="text-gray-500">Nenhum curso matriculado</li>
        <?php endif; ?>
    </ul>

    <hr class="my-4">

    <!-- Meu Perfil (clicável) -->
    <a href="perfil.php" class="flex items-center text-gray-800 font-semibold hover:text-blue-600">
        <i data-feather="user" class="w-5 h-5 mr-2"></i> Meu Perfil
    </a>
</nav>


        <!-- Conteúdo principal -->
        <section class="flex-1 flex flex-col">
            <h2 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
                <i data-feather="message-circle" class="w-5 h-5 mr-2"></i> Chat da Plataforma
            </h2>

            <!-- Chat box -->
            <div id="chat" class="bg-white p-4 h-80 overflow-y-auto rounded-lg shadow mb-4 text-sm sm:text-base"></div>

            <!-- Input de mensagem -->
            <div class="flex flex-col sm:flex-row gap-2">
                <input 
                    id="mensagem" 
                    type="text" 
                    placeholder="Digite sua mensagem" 
                    class="flex-1 p-2 border border-gray-300 rounded shadow focus:outline-none focus:ring-2 focus:ring-blue-400"
                >
                <button 
                    id="enviar" 
                    onclick="enviarMensagem()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow flex items-center justify-center"
                >
                    <i data-feather="send" class="w-4 h-4 mr-1"></i> Enviar
                </button>
            </div>
        </section>
    </main>

    <script>
        feather.replace();
    </script>
</body>
</html>
