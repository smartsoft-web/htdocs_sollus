<?php 
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
include 'header.php';
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

// Buscar os dados do usuário, incluindo emailzoho e senhazoho
$stmtUser = $conn->prepare("SELECT nome_completo, emailzoho, senhazoho FROM usuarios WHERE id = ?");
$stmtUser->bind_param("i", $usuario_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$usuarioDados = $resultUser->fetch_assoc();


// Consulta ao painel_investigativo
$usuario_id = $_SESSION['usuario_id'];
$stmtMind = $conn->prepare("SELECT email, senha FROM painel_investigativo WHERE usuario_id = ?");
$stmtMind->bind_param("i", $usuario_id);
$stmtMind->execute();
$resultMind = $stmtMind->get_result();
$mind7Dados = $resultMind->fetch_assoc();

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
        <!-- Botão Voltar -->
        <a href="redirecionar_painel.php"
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

<section class="pt-24 pb-16 px-6 max-w-5xl mx-auto text-gray-800 dark:text-white">
  <h1 class="text-3xl font-bold mb-8 text-blue-600 dark:text-yellow-400">Criar Licitação / Criar Vagas</h1>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 mb-10">
    <!-- Botão Criar Licitações -->
    <a href="admin_licitacoes.php"
      class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-4 rounded flex items-center justify-center gap-2 font-semibold transition duration-300">
      <i data-lucide="file-plus"></i> Criar Licitações
    </a>
    <button
      onclick="window.location.href='admin_licitacoes_precadastro.php';"
      class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-4 rounded flex items-center justify-center gap-2 font-semibold transition duration-300">
      <i data-lucide="clipboard-list"></i> Pré-Cadastros por Licitação
    </button>
    <button
  onclick="window.location.href='ver_licitacoes.php';"
  class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-4 rounded flex items-center justify-center gap-2 font-semibold transition duration-300">
  <i data-lucide="file-text"></i> Ver Licitações
</button>
    <!-- Botão Criar Vagas -->
<button
  onclick="window.location.href='criar_vaga.php'"
  class="bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded flex items-center justify-center gap-2 font-semibold transition duration-300"
>
  <i data-lucide="briefcase"></i> Criar Vagas
</button>

<!-- Botão Ver Licitações -->



<!-- Botão Ver Vagas -->
<button
  onclick="window.location.href='ver_vagas.php'"
  class="bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded flex items-center justify-center gap-2 font-semibold transition duration-300"
>
  <i data-lucide="briefcase"></i> Ver Vagas
</button>

  </div>
</section>

<!-- Modal de Manutenção -->
<div id="modalManutencao" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60">
  <div class="bg-white rounded-lg shadow-lg max-w-sm w-full p-6 text-center">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Em Manutenção</h2>
    <p class="text-gray-600 mb-6">Esta funcionalidade está temporariamente em manutenção. Tente novamente mais tarde.</p>
    <button onclick="fecharModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Fechar</button>
  </div>
</div>
<script>
  document.querySelectorAll('[data-modal-target]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('modalManutencao').classList.remove('hidden');
    });
  });

  function fecharModal() {
    document.getElementById('modalManutencao').classList.add('hidden');
  }
</script>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
  document.querySelectorAll('.btn-lic').forEach(btn => {
    btn.addEventListener('click', () => {
      const container = document.getElementById('iframeContainer');
      const wrapper = document.getElementById('iframeWrapper');
      wrapper.innerHTML = btn.dataset.src 
        ? `<iframe src="${btn.dataset.src}" frameborder="0" class="w-full h-full"></iframe>`
        : btn.dataset.srcdoc;
      container.classList.remove('hidden');
      container.scrollIntoView({behavior: 'smooth'});
    });
  });

  document.getElementById('closeIframe').addEventListener('click', () => {
    document.getElementById('iframeContainer').classList.add('hidden');
  });
</script>

<?php include 'footer.php'; ?>
