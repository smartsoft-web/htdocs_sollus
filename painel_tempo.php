<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}
include 'header.php';
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

// Buscar dados da tabela sites_usuarios
$stmt = $conn->prepare("SELECT * FROM sites_usuarios WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$site = $result->fetch_assoc();
?>
<!-- SECTION 1: Boas-vindas + Acessos Rápidos -->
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
        <!-- Botão Voltar -->
        <a href="painel.php"
           class="flex items-center space-x-1 bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1.5 rounded-md shadow-sm transition">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span>Voltar</span>
        </a>

        <!-- Botão Sair -->
        <a href="logout.php"
           class="flex items-center space-x-1 bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-1.5 rounded-md shadow-sm transition">
          <i data-lucide="log-out" class="w-4 h-4"></i>
          <span>Sair</span>
        </a>
      </div>
    </div>
  </div>
</section>


<section class="py-10 px-6 bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-white">
  <div class="max-w-5xl mx-auto text-center">
    <h2 class="text-3xl font-bold mb-6 text-blue-600 dark:text-yellow-400">Tempo de Hospedagem e Domínio</h2>

    <?php if ($site): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">

      <!-- HOSPEDAGEM -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-2">Hospedagem</h3>
        <p class="text-sm mb-1">Servidor: <strong><?= htmlspecialchars($site['servidor']) ?></strong></p>
        <p class="text-sm">Início: <strong><?= date('d/m/Y', strtotime($site['inicio_hospedagem'])) ?></strong></p>
        <p class="text-sm mb-3">Fim: <strong><?= date('d/m/Y', strtotime($site['fim_hospedagem'])) ?></strong></p>
        
      </div>

      <!-- DOMÍNIO -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-2">Domínio</h3>
        <p class="text-sm mb-1">Domínio Primário: <strong><?= htmlspecialchars($site['dominio_primario']) ?></strong></p>
        <p class="text-sm mb-1">Domínio Secundário: <strong><?= htmlspecialchars($site['dominio_secundario']) ?></strong></p>
        <p class="text-sm">Início: <strong><?= date('d/m/Y', strtotime($site['inicio_dominio'])) ?></strong></p>
        <p class="text-sm mb-3">Fim: <strong><?= date('d/m/Y', strtotime($site['fim_dominio'])) ?></strong></p>
        
      </div>

    </div>
    <?php else: ?>
      <p class="text-red-500 font-semibold">Nenhuma informação cadastrada ainda.</p>
    <?php endif; ?>
  </div>
</section>

<script>
function countdown(id, endDate) {
  const target = new Date(endDate).getTime();
  const element = document.getElementById(id);
  if (!element) return;

  const update = () => {
    const now = new Date().getTime();
    const diff = target - now;

    if (diff <= 0) {
      element.textContent = "Expirado!";
      element.classList.add("text-red-600");
      return;
    }

    const dias = Math.floor(diff / (1000 * 60 * 60 * 24));
    const horas = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutos = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const segundos = Math.floor((diff % (1000 * 60)) / 1000);

    element.textContent = `${dias}d ${horas}h ${minutos}m ${segundos}s`;
  };

  update();
  setInterval(update, 1000);
}

// Inicializar contagem regressiva
countdown("dominioCountdown", "<?= date('Y-m-d', strtotime($site['fim_dominio'] ?? '')) ?>");
countdown("hospedagemCountdown", "<?= date('Y-m-d', strtotime($site['fim_hospedagem'] ?? '')) ?>");

</script>

<?php include 'footer.php'; ?>