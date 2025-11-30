<?php
session_start();
include 'conexao.php';

$logoPath = 'images/logo.png';
$nomeEmpresa = "SOLLUS OCIDENTAL";

$sql = "SELECT logo_empresa, nome_empresa FROM empresa ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    var_dump($row['logo_empresa']); // 👈 veja se aparece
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
  <div class="w-full max-w-5xl bg-white dark:bg-gray-900 rounded-xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
    
    <!-- Lado Esquerdo (branding) -->
    <div class="bg-gradient-to-br from-blue-600 to-green-500 text-white p-10 hidden md:flex flex-col justify-center">
      <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo da empresa" class="h-8 mb-6">
      <h2 class="text-3xl font-bold mb-4">Bem-vindo a<br><span class="text-white"><?= htmlspecialchars($nomeEmpresa) ?></span>
</h2>
      <p class="text-sm leading-relaxed">
        Soluções integradas em tecnologia e gestão para processos públicos e privados.  
        Segurança, inovação e eficiência para o seu negócio.
      </p>
    </div>

    <!-- Lado Direito (formulário de login) -->
    <div class="p-8 sm:p-10">
      <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-1">Bem-vindo de volta</h2>
      <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Entre com suas credenciais para acessar o sistema</p>

      <!-- Mensagens -->
      <?php if (!empty($_SESSION['msg_sucesso'])): ?>
        <p class="text-green-600 mb-4"><?= htmlspecialchars($_SESSION['msg_sucesso']) ?></p>
        <?php unset($_SESSION['msg_sucesso']); ?>
      <?php endif; ?>

      <?php if (!empty($_SESSION['msg_erro'])): ?>
        <p class="text-red-600 mb-4"><?= htmlspecialchars($_SESSION['msg_erro']) ?></p>
        <?php unset($_SESSION['msg_erro']); ?>
      <?php endif; ?>

      <!-- Formulário -->
      <form action="autenticar.php" method="POST" class="space-y-5">
        <div>
          <label for="usuario" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">E-mail <span class="text-red-500">*</span></label>
          <input type="email" name="usuario" id="usuario" placeholder="seu@email.com" required
            class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
        </div>
        <div>
          <label for="senha" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Senha <span class="text-red-500">*</span></label>
          <div class="relative">
            <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required
              class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-white">
              <i data-lucide="eye" class="w-5 h-5" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="inline-flex items-center">
            <input type="checkbox" class="form-checkbox mr-2">
            <span class="text-gray-600 dark:text-gray-300">Lembrar de mim</span>
          </label>
          <a href="https://wa.me/5524981325219" class="text-blue-600 dark:text-yellow-500 hover:underline">Esqueci minha senha</a>
        </div>

        <button type="submit"
          class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-green-500 hover:from-blue-700 hover:to-green-600 text-white font-semibold px-4 py-2 rounded-md transition">
          <i data-lucide="log-in" class="w-5 h-5"></i>
          <span>Entrar</span>
        </button>
      </form>
<!-- Botão Login Fornecedor -->
<a href="login_fornecedor.php"
  class="mt-4 w-full flex items-center justify-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-semibold px-4 py-2 rounded-md transition">
  <i data-lucide="truck" class="w-5 h-5"></i>
  <span>Acesso Fornecedores</span>
</a>
      <p class="text-sm text-center mt-4 text-gray-600 dark:text-gray-400">
        Não tem uma conta? <a href="#" class="text-blue-600 dark:text-yellow-500 font-semibold hover:underline">Criar conta</a>
      </p>
    </div>
  </div>
</section>

<script>
  function togglePassword() {
    const senha = document.getElementById("senha");
    const icon = document.getElementById("eyeIcon");
    if (senha.type === "password") {
      senha.type = "text";
      icon.setAttribute("data-lucide", "eye-off");
    } else {
      senha.type = "password";
      icon.setAttribute("data-lucide", "eye");
    }
    lucide.createIcons();
  }

  document.addEventListener("DOMContentLoaded", () => {
    lucide.createIcons();
  });
</script>

<?php include 'footer.php'; ?>
