<?php
session_start();
require __DIR__ . '/../config/db.php'; // conexão PDO

// Verifica login e tipo de usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];

// Pega todas as turmas do professor
$stmt = $pdo->prepare("SELECT t.id, t.nome, c.titulo AS curso 
                       FROM turmas t 
                       JOIN cursos c ON t.curso_id = c.id
                       WHERE t.professor_id = ?");
$stmt->execute([$professor_id]);
$turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pega todos os alunos
$alunos = $pdo->query("SELECT id, nome FROM usuarios WHERE tipo = 'aluno' ORDER BY nome ASC")->fetchAll(PDO::FETCH_ASSOC);

// Processa envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $turma_id = $_POST['turma_id'];
    $alunos_ids = $_POST['alunos'] ?? [];

    // Remove alunos antigos da turma
    $del = $pdo->prepare("DELETE FROM turma_alunos WHERE turma_id = ?");
    $del->execute([$turma_id]);

    // Adiciona os novos alunos
    $ins = $pdo->prepare("INSERT INTO turma_alunos (turma_id, aluno_id) VALUES (?, ?)");
    foreach ($alunos_ids as $aluno_id) {
        $ins->execute([$turma_id, $aluno_id]);
    }

    $msg = "Alunos atribuídos com sucesso!";
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atribuir Alunos</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
<div class="max-w-5xl mx-auto py-10">
    <header class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-blue-700">Atribuir Alunos à Turma</h1>
        <a href="turmas.php" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Voltar</a>
    </header>

    <?php if (isset($msg)): ?>
        <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-6 rounded shadow">
        <div class="mb-4">
            <label class="block mb-2 font-semibold">Selecione a Turma:</label>
            <select name="turma_id" class="border p-2 w-full" required>
                <option value="">-- Selecione --</option>
                <?php foreach ($turmas as $t): ?>
                    <option value="<?= $t['id'] ?>">
                        <?= htmlspecialchars($t['nome']) ?> (<?= htmlspecialchars($t['curso']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-semibold">Selecione os Alunos:</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto border p-2">
                <?php foreach ($alunos as $aluno): ?>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="alunos[]" value="<?= $aluno['id'] ?>" class="form-checkbox">
                        <span><?= htmlspecialchars($aluno['nome']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Atribuir Alunos
        </button>
    </form>
</div>
</body>
</html>
