<?php
session_start();
if ($_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['nome'] ?? 'Aluno';

// Buscar cursos do aluno (menu lateral)
$stmt = $pdo->prepare("SELECT c.* FROM cursos c 
                       JOIN curso_alunos m ON c.id = m.curso_id 
                       WHERE m.aluno_id = ?");
$stmt->execute([$usuario_id]);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar dados do aluno
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

$sucesso = false;

// Se formulário enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $cpf = $_POST['cpf'];
    $rg = $_POST['rg'];
    $endereco = $_POST['endereco'];
    $foto_perfil = $usuario['foto_perfil'];

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nome = 'perfil_' . $usuario_id . '.' . $ext;
        $caminho = '../uploads/' . $foto_nome;
        move_uploaded_file($_FILES['foto']['tmp_name'], $caminho);
        $foto_perfil = $foto_nome;
    }

    if (!empty($senha)) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nome=?, email=?, senha=?, cpf=?, rg=?, endereco=?, foto_perfil=? WHERE id=?";
        $params = [$nome, $email, $senha_hash, $cpf, $rg, $endereco, $foto_perfil, $usuario_id];
    } else {
        $sql = "UPDATE usuarios SET nome=?, email=?, cpf=?, rg=?, endereco=?, foto_perfil=? WHERE id=?";
        $params = [$nome, $email, $cpf, $rg, $endereco, $foto_perfil, $usuario_id];
    }

    $stmt = $pdo->prepare($sql);
    $sucesso = $stmt->execute($params);

    // Atualizar dados
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
        <h1 class="text-lg sm:text-xl font-bold text-gray-800">Bem-vindo, <?= htmlspecialchars($usuario_nome) ?></h1>
        <a href="../auth/logout.php" class="flex items-center text-red-500 hover:text-red-700">
            <i data-feather="log-out" class="w-5 h-5 mr-1"></i> Sair
        </a>
    </header>

    <!-- Layout -->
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

            <!-- Link para o perfil -->
            <a href="perfil.php" class="flex items-center text-blue-600 font-semibold">
                <i data-feather="user" class="w-5 h-5 mr-2"></i> Meu Perfil
            </a>
        </nav>

        <!-- Formulário de perfil -->
        <section class="flex-1 bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i data-feather="user" class="w-5 h-5 mr-2"></i> Editar Perfil
            </h2>

            <?php if ($sucesso): ?>
                <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">Dados atualizados com sucesso!</div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                                <div>
                    <label class="block font-medium text-gray-700">Foto de Perfil</label>

                    <?php if (!empty($usuario['foto_perfil'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($usuario['foto_perfil']) ?>" alt="Foto de Perfil" class="w-24 h-24 mt-2 rounded-full object-cover border">
                    <?php endif; ?>
                                        <input type="file" name="foto" accept="image/*" class="w-full">
                </div>
                <div>
                    <label class="block font-medium text-gray-700">Nome</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" class="w-full p-2 border rounded" required>
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" class="w-full p-2 border rounded" required>
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Nova Senha <span class="text-sm text-gray-500">(opcional)</span></label>
                    <input type="password" name="senha" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">CPF</label>
                    <input type="text" name="cpf" value="<?= htmlspecialchars($usuario['cpf'] ?? '') ?>" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">RG</label>
                    <input type="text" name="rg" value="<?= htmlspecialchars($usuario['rg'] ?? '') ?>" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Endereço</label>
                    <input type="text" name="endereco" value="<?= htmlspecialchars($usuario['endereco'] ?? '') ?>" class="w-full p-2 border rounded">
                </div>



                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Salvar Alterações
                </button>
            </form>
        </section>
    </main>

    <script>
        feather.replace();
    </script>
</body>
</html>
