<?php 
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

// Verifica o nível de acesso do usuário
$stmtNivel = $conn->prepare("SELECT nivel_acesso FROM usuarios WHERE id = ?");
$stmtNivel->bind_param("i", $usuario_id);
$stmtNivel->execute();
$resultNivel = $stmtNivel->get_result();
$nivelDados = $resultNivel->fetch_assoc();

// Se não for usuário comum, exibe acesso negado
if (!$nivelDados || $nivelDados['nivel_acesso'] !== 'usuario') {
    echo "<h2 style='color: red; text-align: center; margin-top: 100px;'>Acesso negado. Esta página é restrita a usuários comuns.</h2>";
    exit;
}

include 'header.php';

// Consulta de dados do usuário incluindo campos mind7
$stmtUser = $conn->prepare("SELECT nome_completo, emailzoho, senhazoho, emailtitan, senhatitan, emailmind7, senhamind7 FROM usuarios WHERE id = ?");
$stmtUser->bind_param("i", $usuario_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$usuarioDados = $resultUser->fetch_assoc();

// Consulta ao painel_investigativo como fallback
$stmtMind = $conn->prepare("SELECT email, senha FROM painel_investigativo WHERE usuario_id = ?");
$stmtMind->bind_param("i", $usuario_id);
$stmtMind->execute();
$resultMind = $stmtMind->get_result();
$mind7Dados = $resultMind->fetch_assoc();
?>


<!-- SECTION 1: Boas-vindas + Acessos Rápidos -->
<section class="pt-24 pb-16 px-8 bg-white dark:bg-gray-900 text-gray-800 dark:text-white max-w-4xl mx-auto rounded-lg shadow-md">
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
  <h1 class="text-3xl sm:text-4xl font-extrabold text-blue-700 dark:text-yellow-400 mb-4">
    Olá, <?= htmlspecialchars($_SESSION['nome_completo']) ?> 👋
  </h1>

  <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
    Seja bem-vindo ao seu painel de controle.<br class="hidden sm:block">
    Escolha uma das opções ao lado para começar!
  </p>

  <a href="logout.php"
     class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800
            text-white font-semibold px-6 py-2.5 rounded-lg transition shadow-md hover:shadow-lg focus:outline-none">
    <i data-lucide="log-out" class="w-5 h-5"></i>
    Sair da Conta
  </a>
</div>

<!-- Menu vertical -->
<div class="bg-gray-100 dark:bg-gray-800 rounded-lg shadow-lg p-6 space-y-4 mt-10">
  <h2 class="text-xl font-bold text-blue-600 dark:text-yellow-400 mb-3">Acessos rápidos</h2>

  <!-- Aqui você pode deixar só os botões que fazem sentido para usuário comum -->

  <a href="#" id="btnPainelInvestigativo" class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
    <i data-lucide="search-check" class="w-5 h-5 text-blue-600 dark:text-yellow-400"></i>
    <span>Painel Investigativo</span>
  </a>

  <!-- Modal Painel Investigativo -->
  <div id="modalPainel" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white dark:bg-gray-900 rounded-xl p-6 max-w-md w-full shadow-lg border dark:border-gray-700 relative">
      <button id="btnCloseModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-900 dark:hover:text-white font-bold text-xl">&times;</button>
      <div id="modalContentPainel" class="text-gray-800 dark:text-white">
        <p>Carregando...</p>
      </div>
    </div>
  </div>

  <script>
    const btn = document.getElementById('btnPainelInvestigativo');
    const modal = document.getElementById('modalPainel');
    const modalContent = document.getElementById('modalContentPainel');
    const btnClose = document.getElementById('btnCloseModal');

    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      modal.classList.remove('hidden');
      modalContent.innerHTML = '<p>Carregando...</p>';

      try {
        const response = await fetch('verificar_credenciais_painel.php');
        if(!response.ok) throw new Error('Erro na requisição');
        const data = await response.json();

        if(data.temCredenciais) {
          modalContent.innerHTML = `
            <h2 class="text-xl font-bold mb-4">Suas Credenciais Mind7</h2>
            <p class="mb-2"><strong>Email:</strong> <span id="emailMind7">${data.email}</span>
              <button onclick="copyToClipboard('${data.email}')" class="ml-2 px-2 py-1 bg-blue-600 text-white rounded text-sm">Copiar</button></p>
            <p class="mb-4"><strong>Senha:</strong> <span id="senhaMind7">${data.senha}</span>
              <button onclick="copyToClipboard('${data.senha}')" class="ml-2 px-2 py-1 bg-blue-600 text-white rounded text-sm">Copiar</button></p>
            <a href="https://mind-7.org/acesso/" target="_blank" class="inline-block px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded shadow">Ir para Mind7</a>
          `;
        } else {
          modalContent.innerHTML = `
            <h2 class="text-xl font-bold mb-4">Credenciais não encontradas</h2>
            <p class="mb-4">Você ainda não tem acesso ao Painel Investigativo Mind7.</p>
            <p>Para liberar o acesso, entre em contato conosco.</p>
            <div class="mt-4">
              <a href="https://wa.me/5524981325219" target="_blank" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded shadow inline-block">Falar no WhatsApp</a>
            </div>
          `;
        }
      } catch(err) {
        modalContent.innerHTML = '<p>Erro ao verificar credenciais. Tente novamente mais tarde.</p>';
      }
    });

    btnClose.addEventListener('click', () => {
      modal.classList.add('hidden');
    });

    // Fecha o modal ao clicar fora da caixa
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.add('hidden');
      }
    });

    function copyToClipboard(text) {
      navigator.clipboard.writeText(text).then(() => {
        alert('Copiado para a área de transferência!');
      }).catch(() => {
        alert('Falha ao copiar!');
      });
    }
  </script>

  <!-- Botão que abre modal com dados Zoho -->
  <button id="btnEmailZoho" type="button" 
    class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition w-full text-left">
    <i data-lucide="mail" class="w-5 h-5 text-blue-600 dark:text-yellow-400"></i>
    <span>E-mail Zoho</span>
  </button>

  <!-- Botão para abrir o modal Titan -->
  <button onclick="openModal('modalTitan')" 
    class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
    <i data-lucide="mail-check" class="w-5 h-5 text-blue-600 dark:text-yellow-400"></i>
    <span>E-mail Titan</span>
  </button>

  <!-- Outros links relevantes para usuário comum -->

</div>
  
</section>

<!-- Modal Titan -->
<div id="modalTitan" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-md relative">
    <button onclick="closeModal('modalTitan')" class="absolute top-2 right-2 text-gray-500 hover:text-red-600">
      <i data-lucide="x" class="w-6 h-6"></i>
    </button>

    <h2 class="text-xl font-bold mb-4 text-blue-600 dark:text-yellow-400">Acesso Titan</h2>

    <?php if (!empty($usuarioDados['emailtitan']) && !empty($usuarioDados['senhatitan'])): ?>
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium">E-mail:</label>
          <div class="flex items-center gap-2">
            <input type="text" id="emailTitan" value="<?= htmlspecialchars($usuarioDados['emailtitan']) ?>" 
              class="w-full px-3 py-2 rounded border bg-gray-100 dark:bg-gray-700 text-black dark:text-white" readonly>
            <button onclick="copiarTexto('emailTitan')" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Copiar</button>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium">Senha:</label>
          <div class="flex items-center gap-2">
            <input type="text" id="senhaTitan" value="<?= htmlspecialchars($usuarioDados['senhatitan']) ?>" 
              class="w-full px-3 py-2 rounded border bg-gray-100 dark:bg-gray-700 text-black dark:text-white" readonly>
            <button onclick="copiarTexto('senhaTitan')" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Copiar</button>
          </div>
        </div>

        <a href="https://app.titan.email" target="_blank"
          class="inline-flex items-center gap-2 font-bold px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
          <i data-lucide="external-link" class="w-5 h-5"></i> Acessar Titan
        </a>
      </div>
    <?php else: ?>
      <p class="text-red-600 dark:text-red-400 font-semibold">Você não possui um e-mail Titan cadastrado.</p>
    <?php endif; ?>
  </div>
</div>

<script>
  function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
  }

  function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
  }

  function copiarTexto(id) {
    const input = document.getElementById(id);
    input.select();
    input.setSelectionRange(0, 99999);
    document.execCommand("copy");
    alert("Copiado: " + input.value);
  }

  lucide.createIcons();
</script>

<?php include 'footer.php'; ?>
