<?php
session_start();
if ($_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['nome'] ?? 'Professor';

// Buscar dados do professor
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

    // Upload da foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nome = 'perfil_' . $usuario_id . '.' . $ext;
        $caminho = '../uploads/' . $foto_nome;
        move_uploaded_file($_FILES['foto']['tmp_name'], $caminho);
        $foto_perfil = $foto_nome;
    }

    // Atualização com ou sem nova senha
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

    // Recarregar dados atualizados
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meu Perfil - Professor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
        <h1 class="text-lg sm:text-xl font-bold text-gray-800">Bem-vindo, <?= htmlspecialchars($usuario_nome) ?></h1>
<a href="javascript:history.back()" 
   class="inline-flex items-center bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition">
    <i data-feather="arrow-left" class="w-5 h-5 mr-2"></i> Voltar
</a>

    </header>

    <!-- Layout principal -->
    <main class="flex-1 p-4 flex flex-col md:flex-row gap-6">
        
        <!-- Menu lateral -->
        <nav class="bg-white shadow rounded-lg p-4 md:w-64">
            <h2 class="font-semibold mb-3 text-gray-800 flex items-center">
                <i data-feather="settings" class="w-5 h-5 mr-2"></i> Menu do Professor
            </h2>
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
            <hr class="my-4">
            <a href="perfil.php" class="flex items-center text-blue-600 font-semibold">
                <i data-feather="user" class="w-5 h-5 mr-2"></i> Meu Perfil
            </a>
        </nav>

        <!-- Formulário -->
        <section class="flex-1 bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i data-feather="user" class="w-5 h-5 mr-2"></i> Editar Perfil
            </h2>

            <?php if ($sucesso): ?>
                <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">Dados atualizados com sucesso!</div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-4">

                <!-- Foto de perfil -->
                <div>
                    <label class="block font-medium text-gray-700">Foto de Perfil</label>
                    <?php if (!empty($usuario['foto_perfil'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($usuario['foto_perfil']) ?>" alt="Foto de Perfil" class="w-24 h-24 mt-2 rounded-full object-cover border">
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*" class="w-full mt-2">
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
