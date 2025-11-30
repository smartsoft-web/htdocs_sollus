<?php
session_start();
require __DIR__ . '/../config/db.php';

// Verifica login e tipo de usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];
$erro = '';
$sucesso = '';

// Verifica se o ID da turma foi passado
$turma_id = $_GET['id'] ?? '';
if (!$turma_id) {
    die("Turma não informada.");
}

// Busca a turma
try {
    $stmt = $pdo->prepare("SELECT * FROM turmas WHERE id = ? AND professor_id = ?");
    $stmt->execute([$turma_id, $professor_id]);
    $turma = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$turma) {
        die("Turma não encontrada ou você não tem permissão para editá-la.");
    }

    // Busca cursos do professor
    $stmt = $pdo->prepare("SELECT id, titulo FROM cursos WHERE professor_id = ?");
    $stmt->execute([$professor_id]);
    $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}

// Processa envio do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curso_id  = $_POST['curso_id'] ?? '';
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (!$curso_id || !$nome) {
        $erro = 'Por favor, selecione um curso e insira o nome da turma.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE turmas SET curso_id = ?, nome = ?, descricao = ? WHERE id = ? AND professor_id = ?");
            $stmt->execute([$curso_id, $nome, $descricao, $turma_id, $professor_id]);
            $sucesso = 'Turma atualizada com sucesso!';
            
            // Atualiza dados da turma para exibir no formulário
            $turma['curso_id'] = $curso_id;
            $turma['nome'] = $nome;
            $turma['descricao'] = $descricao;

        } catch (PDOException $e) {
            $erro = "Erro ao atualizar turma: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Turma</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
<div class="max-w-3xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold text-blue-700 mb-6">Editar Turma</h1>

    <?php if ($erro): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($erro) ?></div>
    <?php elseif ($sucesso): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white shadow rounded-lg p-6 space-y-4">
        <div>
            <label class="block mb-1 font-medium">Curso</label>
            <select name="curso_id" class="border rounded w-full p-2" required>
                <option value="">Selecione um curso</option>
                <?php foreach ($cursos as $curso): ?>
<option value="<?= $curso['id'] ?>" <?= ($curso['id'] == ($turma['curso_id'] ?? '')) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($curso['titulo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Nome da Turma</label>
            <input type="text" name="nome" class="border rounded w-full p-2" value="<?= htmlspecialchars($turma['nome']) ?>" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Descrição (opcional)</label>
            <textarea name="descricao" class="border rounded w-full p-2" rows="3"><?= htmlspecialchars($turma['descricao']) ?></textarea>
        </div>

        <div class="flex justify-between">
            <a href="turmas.php" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Cancelar</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar Alterações</button>
        </div>
    </form>
</div>
</body>
</html>
