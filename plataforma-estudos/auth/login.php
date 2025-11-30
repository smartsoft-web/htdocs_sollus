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
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['tipo'] = $user['tipo'];

        if ($lembrar) {
            setcookie("email", $email, time() + (30*24*60*60), "/");
            setcookie("token_login", password_hash($user['senha'], PASSWORD_DEFAULT), time() + (30*24*60*60), "/");
        } else {
            setcookie("email", "", time() - 3600, "/");
            setcookie("token_login", "", time() - 3600, "/");
        }

        header("Location: ../" . ($user['tipo']==='professor' ? 'professor' : 'aluno') . "/dashboard.php");
        exit;
    } else {
        $erro = "Credenciais inválidas!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex">
  <!-- Lado esquerdo com destaque do filme -->
  <div class="hidden lg:flex w-1/2 relative bg-cover bg-center" style="background-image:url('img/bg-filme.jpg');">
    <div class="absolute inset-0 bg-black/60 flex flex-col justify-center p-10">
      <div class="flex items-center gap-2 mb-3">
        <span class="bg-red-600 text-white px-2 py-1 rounded text-xs font-bold uppercase">SOLLUS OCIDENTAL</span>
        <span class="text-white text-sm">Plataforma</span>
      </div>
      <h1 class="text-4xl font-bold text-white mb-3">STUDEO</h1>
      <h2 class="text-white font-semibold mb-1">Sollus Ocidental</h2>
      <p class="text-gray-200 max-w-md text-sm leading-relaxed">
        Educando mentes e inspirando corações para um futuro guiado por valores e sabedoria.
      </p>
    </div>
  </div>

  <!-- Lado direito: formulário -->
  <div class="flex flex-1 items-center justify-center bg-gradient-to-b from-green-50 to-green-100 p-6">
    <div class="w-full max-w-md bg-white shadow-xl rounded-xl p-8">
      <div class="flex justify-center mb-6">
        <img src="img/logo.png" alt="Logo" class="h-12">
      </div>

      <?php if(isset($erro)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center">
          <?= $erro ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">Usuário</label>
          <div class="flex items-center border rounded-lg px-3">
            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 018 16h8a4 4 0 012.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <input type="email" name="email" class="flex-1 py-2 outline-none" placeholder="Digite seu e-mail" 
              value="<?= isset($_COOKIE['email']) ? htmlspecialchars($_COOKIE['email']) : '' ?>" required>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Senha</label>
          <div class="flex items-center border rounded-lg px-3">
            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.657-1.343-3-3-3S6 9.343 6 11v2H5a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2h-1v-2c0-1.657-1.343-3-3-3s-3 1.343-3 3z"/>
            </svg>
            <input type="password" name="senha" class="flex-1 py-2 outline-none" placeholder="Digite sua senha" required>
          </div>
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2">
            <input type="checkbox" name="lembrar" <?= isset($_COOKIE['email']) ? 'checked' : '' ?>>
            Lembrar-me
          </label>
          <a href="#" class="text-green-700 hover:underline">Esqueceu a senha?</a>
        </div>

        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg">
          Entrar
        </button>

        <button type="button" class="w-full border border-gray-300 py-2 rounded-lg flex items-center justify-center gap-2 mt-3">
          <img src="https://www.svgrepo.com/show/355037/google.svg" alt="" class="h-5">
          Entrar com Google
        </button>
      </form>

      <div class="mt-6 text-center text-xs text-gray-500">
        Português - Brasil (pt_br) • Aviso de Cookies
      </div>
    </div>
  </div>
</body>
</html>
