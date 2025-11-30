<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $senha = $_POST['senha'];
    $nome_completo = trim($_POST['nome_completo']);

    if ($usuario === '' || $senha === '' || $nome_completo === '') {
        $erro = "Preencha todos os campos.";
    } else {
        // Verifica se já existe o usuário
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $erro = "Usuário já cadastrado.";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (usuario, senha, nome_completo) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $usuario, $senha_hash, $nome_completo);
            if ($stmt->execute()) {
                $_SESSION['msg_sucesso'] = "Cadastro realizado com sucesso. Faça login!";
                header("Location: login.php");
                exit;
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>

<?php include 'header.php'; ?>
<section class="min-h-screen flex items-center justify-center px-6">
  <div class="max-w-md w-full bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg">
    <h2 class="text-3xl font-extrabold text-center text-blue-600 dark:text-yellow-500 mb-6">Criar Conta</h2>

    <?php if (!empty($erro)): ?>
      <p class="text-red-600 mb-4"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div>
        <label for="nome_completo" class="block text-sm font-medium">Nome Completo</label>
        <input type="text" name="nome_completo" id="nome_completo" required
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white" />
      </div>
      <div>
        <label for="usuario" class="block text-sm font-medium">Usuário</label>
        <input type="text" name="usuario" id="usuario" required
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white" />
      </div>
      <div>
        <label for="senha" class="block text-sm font-medium">Senha</label>
        <input type="password" name="senha" id="senha" required
          class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white" />
      </div>
      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-yellow-500 dark:hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-md transition">
        Cadastrar
      </button>
    </form>
    <p class="text-center mt-4 text-sm text-gray-600 dark:text-gray-400">
      Já tem uma conta? <a href="login.php" class="text-blue-600 dark:text-yellow-500 font-semibold hover:underline">Entrar</a>
    </p>
  </div>
</section>
<?php include 'footer.php'; ?>
