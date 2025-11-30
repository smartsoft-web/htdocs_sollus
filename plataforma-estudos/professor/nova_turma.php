<?php
session_start();
require __DIR__ . '/../config/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];
$erro = '';
$sucesso = '';

// Busca cursos do professor
try {
    $stmt = $pdo->prepare("SELECT id, titulo FROM cursos WHERE professor_id = ?");
    $stmt->execute([$professor_id]);
    $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar cursos: " . $e->getMessage());
}

// Processa envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curso_ids = $_POST['curso_ids'] ?? [];
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (empty($curso_ids) || !$nome) {
        $erro = 'Por favor, selecione pelo menos um curso e insira o nome da turma.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO turmas (nome, descricao, professor_id, criado_em) 
                 VALUES (?, ?, ?, NOW())"
            );
            $stmt->execute([$nome, $descricao, $professor_id]);
            $turma_id = $pdo->lastInsertId();

            // Vincula a turma a todos os cursos selecionados
            $stmtCurso = $pdo->prepare("INSERT INTO turma_cursos (turma_id, curso_id) VALUES (?, ?)");
            foreach ($curso_ids as $cid) {
                $stmtCurso->execute([$turma_id, $cid]);
            }

            $sucesso = 'Turma criada e vinculada aos cursos selecionados com sucesso!';
        } catch (PDOException $e) {
            $erro = "Erro ao criar turma: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Criar Nova Turma</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
<div class="max-w-3xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold text-blue-700 mb-6">Criar Nova Turma</h1>

    <?php if ($erro): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($erro) ?></div>
    <?php elseif ($sucesso): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= htmlspecialchars($sucesso) ?> 
            <a href="turmas.php" class="underline text-blue-600">Voltar para Turmas</a>
        </div>
    <?php endif; ?>

    <form method="POST" class="bg-white shadow rounded-lg p-6 space-y-4">
        <div>
            <label class="block mb-1 font-medium">Cursos</label>
            <select name="curso_ids[]" multiple class="border rounded w-full p-2 h-40" required>
                <?php foreach ($cursos as $curso): ?>
                    <option value="<?= $curso['id'] ?>"><?= htmlspecialchars($curso['titulo']) ?></option>
                <?php endforeach; ?>
            </select>
            <p class="text-gray-500 text-sm mt-1">Segure Ctrl (ou Cmd) para selecionar múltiplos cursos</p>
        </div>

        <div>
            <label class="block mb-1 font-medium">Nome da Turma</label>
            <input type="text" name="nome" class="border rounded w-full p-2" placeholder="Ex: Turma A" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Descrição (opcional)</label>
            <textarea name="descricao" class="border rounded w-full p-2" rows="3" placeholder="Breve descrição da turma"></textarea>
        </div>

        <div class="flex justify-between">
            <a href="turmas.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Cancelar</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Criar Turma</button>
        </div>
    </form>
</div>
</body>
</html>
