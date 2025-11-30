<?php
session_start();
include 'conexao.php';

// Verifica se está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$erro = '';
$sucesso = '';

// Pega dados atuais do usuário
$stmt = $conn->prepare("SELECT usuario, senha FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_usuario = trim($_POST['usuario'] ?? '');
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    // Valida novo usuário
    if ($novo_usuario === '') {
        $erro = "O campo usuário não pode estar vazio.";
    } elseif ($novo_usuario !== $user['usuario']) {
        // Verifica se novo usuário já existe
        $verifica = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ? AND id != ?");
        $verifica->bind_param("si", $novo_usuario, $usuario_id);
        $verifica->execute();
        $verifica->store_result();

        if ($verifica->num_rows > 0) {
            $erro = "Usuário já está em uso.";
        }
    }

    // Se quer alterar senha
    if (!$erro && ($nova_senha !== '' || $confirma_senha !== '' || $senha_atual !== '')) {
        if (!password_verify($senha_atual, $user['senha'])) {
            $erro = "Senha atual incorreta.";
        } elseif ($nova_senha === '') {
            $erro = "Digite a nova senha.";
        } elseif ($nova_senha !== $confirma_senha) {
            $erro = "Nova senha e confirmação não conferem.";
        }
    }

    // Se não houve erro, atualiza o banco
    if (!$erro) {
        if ($nova_senha !== '') {
            $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET usuario = ?, senha = ? WHERE id = ?");
            $stmt->bind_param("ssi", $novo_usuario, $nova_senha_hash, $usuario_id);
        } else {
            // Só atualiza usuário
            $stmt = $conn->prepare("UPDATE usuarios SET usuario = ? WHERE id = ?");
            $stmt->bind_param("si", $novo_usuario, $usuario_id);
        }

        if ($stmt->execute()) {
            $sucesso = "Dados atualizados com sucesso!";
            $user['usuario'] = $novo_usuario;
        } else {
            $erro = "Erro ao atualizar os dados.";
        }
    }
}

include 'header.php';
?>

<!-- Botão WhatsApp -->
<button id="whatsappButton" 
  onclick="window.location.href='https://wa.me/553591664866'" 
  class="fixed bottom-20 right-5 bg-blue-600 dark:bg-yellow-500 text-white dark:text-black p-3 rounded-full shadow z-50 flex items-center justify-center transition-colors duration-300">
  <img src="images/whatsapp.png" alt="WhatsApp" class="h-6 w-6" />
</button>

<!-- Botão Modo Escuro -->
<button id="contrastToggle" onclick="toggleContrast()" 
  class="fixed bottom-5 right-5 bg-blue-600 dark:bg-yellow-500 text-white dark:text-black p-3 rounded-full shadow z-50 flex items-center justify-center transition-colors duration-300">
  <svg id="iconSun" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="5" stroke-linecap="round" stroke-linejoin="round"/>
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M16.36 16.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M16.36 7.64l1.42-1.42"/>
  </svg>
  <svg id="iconMoon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 0111.21 3 7 7 0 0021 12.79z"/>
  </svg>
</button>

<!-- Script para alternar o modo escuro -->
<script>
  function toggleContrast() {
    const html = document.documentElement;
    html.classList.toggle('dark');

    const isDark = html.classList.contains('dark');
    document.getElementById('iconSun').classList.toggle('hidden', isDark);
    document.getElementById('iconMoon').classList.toggle('hidden', !isDark);

    // opcional: salvar preferência no localStorage
    localStorage.setItem('modo_escuro', isDark ? '1' : '0');
  }

  // Restaurar preferência do modo escuro ao carregar
  document.addEventListener('DOMContentLoaded', () => {
    const prefereDark = localStorage.getItem('modo_escuro') === '1';
    if (prefereDark) document.documentElement.classList.add('dark');
    updateIcons();
  });

  function updateIcons() {
    const isDark = document.documentElement.classList.contains('dark');
    document.getElementById('iconSun').classList.toggle('hidden', isDark);
    document.getElementById('iconMoon').classList.toggle('hidden', !isDark);
  }
</script>



<section class="min-h-screen flex items-center justify-center px-6 py-12">
  <div class="max-w-md w-full bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-extrabold text-center text-blue-600 dark:text-yellow-500 mb-6">Alterar Usuário e Senha</h2>

    <?php if ($erro): ?>
      <p class="text-red-600 mb-4"><?= htmlspecialchars($erro) ?></p>
    <?php elseif ($sucesso): ?>
      <p class="text-green-600 mb-4"><?= htmlspecialchars($sucesso) ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div>
        <label for="usuario" class="block text-sm font-medium">E-mail</label>
        <input type="text" name="usuario" id="usuario" required
          value="<?= htmlspecialchars($user['usuario']) ?>"
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-600 dark:focus:ring-yellow-500 focus:outline-none" />
      </div>

      <div>
        <label for="senha_atual" class="block text-sm font-medium">Senha Atual</label>
        <input type="password" name="senha_atual" id="senha_atual" required
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-600 dark:focus:ring-yellow-500 focus:outline-none" />
      </div>

      <div>
        <label for="nova_senha" class="block text-sm font-medium">Nova Senha</label>
        <input type="password" name="nova_senha" id="nova_senha"
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-600 dark:focus:ring-yellow-500 focus:outline-none" />
      </div>

      <div>
        <label for="confirma_senha" class="block text-sm font-medium">Confirmar Nova Senha</label>
        <input type="password" name="confirma_senha" id="confirma_senha"
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-600 dark:focus:ring-yellow-500 focus:outline-none" />
      </div>

      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-yellow-500 dark:hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-md transition">
        Atualizar
      </button>
    </form>
  </div>
</section>

<style>
@keyframes fade-in-up {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.animate-fade-in-up {
  animation: fade-in-up 0.8s ease-out forwards;
}
</style>


<?php include 'footer.php'; ?>
