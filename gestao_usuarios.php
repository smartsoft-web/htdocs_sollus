<?php
session_start();
require 'conexao.php';

// Apenas administradores podem acessar
if (!isset($_SESSION['usuario_id']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// --- Adicionar novo usuário ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_usuario'])) {
    $username = $_POST['username'];
    $usuario = $_POST['usuario'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
    $nome_completo = $_POST['nome_completo'];
    $emailtitan = $_POST['emailtitan'];
    $senhatitan = $_POST['senhatitan'];
    $nivel_acesso = $_POST['nivel_acesso'];
    $tipo_usuario = $_POST['tipo_usuario'];

    $sql = "INSERT INTO usuarios (username, usuario, senha, nome_completo, emailtitan, senhatitan, nivel_acesso, tipo_usuario)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $usuario, $senha, $nome_completo, $emailtitan, $senhatitan, $nivel_acesso, $tipo_usuario]);
    header("Location: gestao_usuarios.php");
    exit;
}

// --- Atualizar permissões ---
if (isset($_POST['editar_permissao'])) {
    $id = $_POST['id'];
    $nivel_acesso = $_POST['nivel_acesso'];
    $tipo_usuario = $_POST['tipo_usuario'];

    $sql = "UPDATE usuarios SET nivel_acesso=?, tipo_usuario=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nivel_acesso, $tipo_usuario, $id]);
    header("Location: gestao_usuarios.php");
    exit;
}

// --- Deletar usuário ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);
    header("Location: gestao_usuarios.php");
    exit;
}

// --- Listar usuários ---
$usuarios = $pdo->query("SELECT id, username, usuario, nome_completo, nivel_acesso, tipo_usuario, telefone, cidade 
                         FROM usuarios ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Usuários e Permissões</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-6xl mx-auto mt-8">
        <h1 class="text-2xl font-bold text-blue-700 mb-6">👥 Gestão de Usuários e Permissões</h1>

        <!-- Tabela de usuários -->
        <div class="bg-white shadow rounded-lg p-4">
            <table class="min-w-full border">
                <thead class="bg-blue-50">
                    <tr>
                        <th class="px-3 py-2 border">ID</th>
                        <th class="px-3 py-2 border">Nome Completo</th>
                        <th class="px-3 py-2 border">Usuário</th>
                        <th class="px-3 py-2 border">Cidade</th>
                        <th class="px-3 py-2 border">Nível</th>
                        <th class="px-3 py-2 border">Tipo</th>
                        <th class="px-3 py-2 border">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr class="hover:bg-gray-100">
                        <td class="border px-3 py-2"><?= $u['id'] ?></td>
                        <td class="border px-3 py-2"><?= htmlspecialchars($u['nome_completo']) ?></td>
                        <td class="border px-3 py-2"><?= htmlspecialchars($u['usuario']) ?></td>
                        <td class="border px-3 py-2"><?= htmlspecialchars($u['cidade']) ?></td>
                        <td class="border px-3 py-2"><?= htmlspecialchars($u['nivel_acesso']) ?></td>
                        <td class="border px-3 py-2"><?= htmlspecialchars($u['tipo_usuario']) ?></td>
                        <td class="border px-3 py-2 flex gap-2">
                            <!-- Editar permissões -->
                            <form method="post" class="flex gap-1">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <select name="nivel_acesso" class="border rounded px-1">
                                    <option value="admin" <?= $u['nivel_acesso']=='admin'?'selected':'' ?>>Admin</option>
                                    <option value="usuario" <?= $u['nivel_acesso']=='usuario'?'selected':'' ?>>Usuário</option>
                                    <option value="fornecedores" <?= $u['nivel_acesso']=='fornecedores'?'selected':'' ?>>Fornecedor</option>
                                    <option value="medico" <?= $u['nivel_acesso']=='medico'?'selected':'' ?>>Médico</option>
                                </select>
                                <select name="tipo_usuario" class="border rounded px-1">
                                    <option value="admin" <?= $u['tipo_usuario']=='admin'?'selected':'' ?>>Admin</option>
                                    <option value="usuario" <?= $u['tipo_usuario']=='usuario'?'selected':'' ?>>Usuário</option>
                                    <option value="fornecedores" <?= $u['tipo_usuario']=='fornecedores'?'selected':'' ?>>Fornecedor</option>
                                    <option value="medico" <?= $u['tipo_usuario']=='medico'?'selected':'' ?>>Médico</option>
                                </select>
                                <button type="submit" name="editar_permissao" class="bg-green-500 text-white px-2 py-1 rounded">Salvar</button>
                            </form>
                            <a href="?delete=<?= $u['id'] ?>" class="bg-red-500 text-white px-2 py-1 rounded" 
                               onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Adicionar novo usuário -->
        <div class="bg-white shadow rounded-lg p-4 mt-8">
            <h2 class="text-xl font-semibold mb-4">➕ Adicionar Novo Usuário</h2>
            <form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="username" placeholder="Username" class="border p-2 rounded" required>
                <input type="text" name="usuario" placeholder="Usuário" class="border p-2 rounded" required>
                <input type="password" name="senha" placeholder="Senha" class="border p-2 rounded" required>
                <input type="text" name="nome_completo" placeholder="Nome Completo" class="border p-2 rounded" required>
                <input type="email" name="emailtitan" placeholder="Email Titan" class="border p-2 rounded" required>
                <input type="password" name="senhatitan" placeholder="Senha Titan" class="border p-2 rounded" required>
                <select name="nivel_acesso" class="border p-2 rounded" required>
                    <option value="usuario">Usuário</option>
                    <option value="admin">Admin</option>
                    <option value="fornecedores">Fornecedor</option>
                    <option value="medico">Médico</option>
                </select>
                <select name="tipo_usuario" class="border p-2 rounded" required>
                    <option value="usuario">Usuário</option>
                    <option value="admin">Admin</option>
                    <option value="fornecedores">Fornecedor</option>
                    <option value="medico">Médico</option>
                </select>
                <button type="submit" name="add_usuario" class="col-span-2 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Adicionar</button>
            </form>
        </div>
    </div>
</body>
</html>
