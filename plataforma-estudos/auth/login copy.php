<?php
session_start();
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $lembrar = isset($_POST['lembrar']);

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($senha, $user['senha'])) {
        // Cria sessão
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['tipo'] = $user['tipo'];

        // Cria cookies se "lembrar-me" estiver marcado
        if ($lembrar) {
            setcookie("email", $email, time() + (30*24*60*60), "/"); // 30 dias
            setcookie("token_login", password_hash($user['senha'], PASSWORD_DEFAULT), time() + (30*24*60*60), "/");
        } else {
            setcookie("email", "", time() - 3600, "/");
            setcookie("token_login", "", time() - 3600, "/");
        }

        if ($user['tipo'] === 'professor') {
            header("Location: ../professor/dashboard.php");
        } else {
            header("Location: ../aluno/dashboard.php");
        }
        exit;
    } else {
        $erro = "Credenciais inválidas!";
    }
} else {
    // Login automático via cookie
    if (isset($_COOKIE['email']) && isset($_COOKIE['token_login'])) {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_COOKIE['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($user['senha'], $_COOKIE['token_login'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['tipo'] = $user['tipo'];

            if ($user['tipo'] === 'professor') {
                header("Location: ../professor/dashboard.php");
            } else {
                header("Location: ../aluno/dashboard.php");
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-500 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-md">
        <div class="flex justify-center mb-6">
            <img src="/img/logo.png" alt="Logo" class="h-12">
        </div>
        <?php if(isset($erro)): ?>
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-center"><?= $erro ?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="email" name="email" placeholder="Identificação de usuário" 
                class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-600" 
                required
                value="<?= isset($_COOKIE['email']) ? htmlspecialchars($_COOKIE['email']) : '' ?>">
            
            <input type="password" name="senha" placeholder="Senha" 
                class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required>

            <div class="flex items-center">
                <input type="checkbox" name="lembrar" id="lembrar" class="mr-2" <?= isset($_COOKIE['email']) ? 'checked' : '' ?>>
                <label for="lembrar" class="text-sm">Lembrar-me</label>
            </div>

            <button type="submit" 
                class="w-full bg-blue-900 text-white py-2 rounded hover:bg-blue-800 transition-colors">
                Acessar
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="#" class="text-blue-900 hover:underline text-sm">Perdeu a senha?</a>
        </div>
        <div class="mt-6 flex justify-between text-gray-600 text-sm">
            <span>Português - Brasil (pt_br)</span>
            <span>Aviso de Cookies</span>
        </div>
    </div>
</body>
</html>
