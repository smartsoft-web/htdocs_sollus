<?php
session_start();
include 'conexao.php';

// Logo e nome da empresa
$logoPath = 'images/logo.png';
$nomeEmpresa = "SOLLUS OCIDENTAL";

$sql = "SELECT logo_empresa, nome_empresa FROM empresa ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    if (!empty($row['logo_empresa']) && file_exists('uploads/logos/' . $row['logo_empresa'])) {
        $logoPath = 'uploads/logos/' . $row['logo_empresa'];
    }
    if (!empty($row['nome_empresa'])) {
        $nomeEmpresa = $row['nome_empresa'];
    }
}

include 'header.php';
?>

<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-green-100 dark:from-gray-900 dark:to-gray-800">
  <div class="w-full max-w-4xl bg-white dark:bg-gray-900 rounded-xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
    
    <!-- Branding -->
    <div class="bg-gradient-to-br from-blue-600 to-green-500 text-white p-10 hidden md:flex flex-col justify-center">
      <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo da empresa" class="h-10 mb-6">
      <h2 class="text-3xl font-bold mb-4"><?= htmlspecialchars($nomeEmpresa) ?></h2>
      <p class="text-sm leading-relaxed">
        Crie sua conta para acessar os serviços com segurança e eficiência.
      </p>
    </div>

    <!-- Formulário -->
    <div class="p-8 sm:p-10">
      <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-1">Criar Conta</h2>
      <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Preencha os campos para se cadastrar no sistema.</p>

      <?php if (!empty($_SESSION['msg'])): ?>
        <p class="mb-4 text-red-500"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
      <?php endif; ?>

      <form action="processa_cadastro.php" method="POST" class="space-y-5">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome Completo *</label>
          <input type="text" name="nome_completo" required class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 text-gray-800 dark:text-white">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">E-mail *</label>
          <input type="email" name="usuario" required class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 text-gray-800 dark:text-white">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Senha *</label>
          <input type="password" name="senha" required class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 text-gray-800 dark:text-white">
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-green-500 hover:from-blue-700 hover:to-green-600 text-white font-semibold px-4 py-2 rounded-md transition">
          Cadastrar
        </button>
      </form>

      <p class="text-sm text-center mt-4 text-gray-600 dark:text-gray-400">
        Já tem uma conta? <a href="login.php" class="text-blue-600 dark:text-yellow-500 font-semibold hover:underline">Entrar</a>
      </p>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
