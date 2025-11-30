<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

// Buscar dados da empresa
$stmt = $conn->prepare("SELECT * FROM empresa WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$empresa = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_empresa = $_POST['nome_empresa'];
    $razao_social = $_POST['razao_social'];
    $nome_administrador = $_POST['nome_administrador'];
    $cnpj = $_POST['cnpj'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];

    $logo_path = $empresa['logo_empresa'] ?? null;

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $permitidos = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];
        if (in_array($_FILES['logo']['type'], $permitidos)) {
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $logo_path = "uploads/logos/logo_usuario_{$usuario_id}." . $ext;
            move_uploaded_file($_FILES['logo']['tmp_name'], $logo_path);
        }
    }

    if ($empresa) {
        $stmt = $conn->prepare("UPDATE empresa SET nome_empresa=?, razao_social=?, nome_administrador=?, cnpj=?, endereco=?, telefone=?, logo_empresa=? WHERE usuario_id=?");
        $stmt->bind_param("sssssssi", $nome_empresa, $razao_social, $nome_administrador, $cnpj, $endereco, $telefone, $logo_path, $usuario_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO empresa (nome_empresa, razao_social, nome_administrador, cnpj, endereco, telefone, logo_empresa, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $nome_empresa, $razao_social, $nome_administrador, $cnpj, $endereco, $telefone, $logo_path, $usuario_id);
    }

    $stmt->execute();

    header("Location: empresa.php?salvo=1");
    exit;
}

include 'header.php';
?>

<section class="pt-20 pb-6 px-4 bg-white dark:bg-gray-900 text-gray-800 dark:text-white">
  <div class="max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 text-center">
      <h1 class="text-3xl font-extrabold text-blue-700 dark:text-yellow-400 mb-3">
        Olá, <?= htmlspecialchars($_SESSION['nome_completo']) ?> 👋
      </h1>
      <p class="text-base text-gray-600 dark:text-gray-300 mb-5 leading-relaxed max-w-md mx-auto">
        Seja bem-vindo ao seu painel de controle.<br>
        Escolha uma das opções ao lado para começar!
      </p>
      <div class="inline-flex space-x-3">
        <a href="painel.php" class="flex items-center space-x-1 bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1.5 rounded-md shadow-sm transition">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span>Voltar</span>
        </a>
        <a href="logout.php" class="flex items-center space-x-1 bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-1.5 rounded-md shadow-sm transition">
          <i data-lucide="log-out" class="w-4 h-4"></i>
          <span>Sair</span>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="pt-24 pb-16 px-8 bg-white dark:bg-gray-900 text-gray-800 dark:text-white max-w-4xl mx-auto rounded-lg shadow-md">
  <h1 class="text-3xl font-bold mb-6 text-blue-600 dark:text-yellow-400">Gerenciar Empresa</h1>

  <?php if (isset($_GET['salvo'])): ?>
    <div class="bg-green-100 text-green-700 p-3 rounded mb-6">Dados salvos com sucesso!</div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block font-semibold">Nome da Empresa</label>
      <input type="text" name="nome_empresa" required value="<?= htmlspecialchars($empresa['nome_empresa'] ?? '') ?>" class="w-full p-2 rounded border dark:bg-gray-800 dark:text-white">
    </div>

    <div>
      <label class="block font-semibold">Razão Social</label>
      <input type="text" name="razao_social" value="<?= htmlspecialchars($empresa['razao_social'] ?? '') ?>" class="w-full p-2 rounded border dark:bg-gray-800 dark:text-white">
    </div>

    <div>
      <label class="block font-semibold">Nome do Administrador</label>
      <input type="text" name="nome_administrador" required value="<?= htmlspecialchars($empresa['nome_administrador'] ?? '') ?>" class="w-full p-2 rounded border dark:bg-gray-800 dark:text-white">
    </div>

    <div>
      <label class="block font-semibold">CNPJ</label>
      <input type="text" name="cnpj" value="<?= htmlspecialchars($empresa['cnpj'] ?? '') ?>" class="w-full p-2 rounded border dark:bg-gray-800 dark:text-white">
    </div>

    <div>
      <label class="block font-semibold">Telefone</label>
      <input type="text" name="telefone" id="telefone" value="<?= htmlspecialchars($empresa['telefone'] ?? '') ?>" placeholder="(00) 00000-0000" class="w-full p-2 rounded border dark:bg-gray-800 dark:text-white">
    </div>

    <div>
      <label class="block font-semibold">Endereço</label>
      <textarea name="endereco" rows="3" class="w-full p-2 rounded border dark:bg-gray-800 dark:text-white"><?= htmlspecialchars($empresa['endereco'] ?? '') ?></textarea>
    </div>

    <div>
      <label class="block font-semibold">Logo da Empresa</label>
      <input type="file" name="logo" accept="image/*" onchange="previewLogo(this)" class="block mt-2">
      <?php if (!empty($empresa['logo_empresa']) && file_exists($empresa['logo_empresa'])): ?>
        <img src="<?= $empresa['logo_empresa'] ?>" id="logoPreview" class="mt-4 w-40 h-auto rounded shadow">
      <?php else: ?>
        <img id="logoPreview" class="mt-4 w-40 h-auto rounded hidden">
      <?php endif; ?>
    </div>

    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold">Salvar Empresa</button>
  </form>
</section>

<script>
  function previewLogo(input) {
    const preview = document.getElementById('logoPreview');
    const file = input.files[0];
    if (file && file.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    }
  }

  // Máscara de telefone
  document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('telefone');
    input.addEventListener('input', () => {
      let v = input.value.replace(/\D/g, '');
      v = v.replace(/^(\d{2})(\d)/g, '($1) $2');
      v = v.replace(/(\d{5})(\d)/, '$1-$2');
      input.value = v.slice(0, 15);
    });
  });
</script>

<?php include 'footer.php'; ?>
