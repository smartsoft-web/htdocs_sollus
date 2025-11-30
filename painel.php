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

// Se não for administrador, exibe acesso negado
if (!$nivelDados || $nivelDados['nivel_acesso'] !== 'admin') {
    echo "<h2 style='color: red; text-align: center; margin-top: 100px;'>Acesso negado. Esta página é restrita a administradores.</h2>";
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


    <button id="btnPainelAdmin" 
      class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition w-full text-left">
      <i data-lucide="layout-dashboard" class="w-5 h-5 text-blue-600 dark:text-yellow-400"></i>
      <span>Painel Administrativo</span>
    </button>

<a href="#" id="btnPainelInvestigativo" class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search-check" class="lucide lucide-search-check w-5 h-5 text-blue-600 dark:text-yellow-400"><path d="m8 11 2 2 4-4"></path><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
  <span>Painel Investigativo</span>
</a>

<!-- Modal -->
<div id="modalPainel" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white dark:bg-gray-900 rounded-xl p-6 max-w-md w-full shadow-lg border dark:border-gray-700 relative">
    <button id="btnCloseModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-900 dark:hover:text-white font-bold text-xl">×</button>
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


<a href="licitacoes.php" class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="folder-search" class="lucide lucide-folder-search w-5 h-5 text-blue-600 dark:text-yellow-400"><path d="M10.7 20H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H20a2 2 0 0 1 2 2v4.1"></path><path d="m21 21-1.9-1.9"></path><circle cx="17" cy="17" r="3"></circle></svg>
  <span>Criar Licitação / Criar Vagas</span>
</a>

    <a href="empresa.php" class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="building-2" class="lucide lucide-building-2 w-5 h-5 text-blue-600 dark:text-yellow-400"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path><path d="M10 6h4"></path><path d="M10 10h4"></path><path d="M10 14h4"></path><path d="M10 18h4"></path></svg>
      <span>Gerenciar Empresa</span>
    </a>
    <a href="nf_sistema" class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="file-text" class="lucide lucide-file-text w-5 h-5 text-blue-600 dark:text-yellow-400"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M10 9H8"></path><path d="M16 13H8"></path><path d="M16 17H8"></path></svg>
  <span>Nota Fiscal</span>
</a>

<a href="billing.php" class="flex items-center gap-3 p-3 rounded transition
                        bg-red-100 hover:bg-red-200 dark:bg-red-800 dark:hover:bg-red-700
          " onclick="alert('Você ainda não adicionou informações bancárias. Por favor, preencha seus dados de faturamento.');">
   
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="alert-circle" class="lucide lucide-alert-circle w-5 h-5 text-red-600 dark:text-yellow-400"><circle cx="12" cy="12" r="10"></circle><line x1="12" x2="12" y1="8" y2="12"></line><line x1="12" x2="12.01" y1="16" y2="16"></line></svg>
  
  <span>Conta de Faturamento</span>
</a>




  <!-- Botão Documentos da Empresa -->
  <a href="painel_transparencia.php" class="flex items-center gap-3 p-3 bg-white dark:bg-gray-700 rounded hover:bg-blue-50 dark:hover:bg-gray-600 transition">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="briefcase" class="lucide lucide-briefcase w-5 h-5 text-purple-600 dark:text-purple-400"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect></svg>
    <span>Documentos da Empresa</span>
  </a>
  </div>

<!-- Modal -->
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

  
</section>

<!-- SECTION 2: Painéis Exclusivos -->


<!-- Modal Painel Administrativo -->
<div id="modalPainelAdmin" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg max-w-sm w-full p-6 relative">
    <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-yellow-400">Painel Administrativo</h3>
    <div class="flex flex-col gap-4">
      <a href="auditorias.php" class="flex items-center gap-3 justify-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition">
        <i data-lucide="trending-up" class="w-6 h-6"></i>
        <span>Logs de Auditoria</span>
      </a>
    </div>
    <button id="closeModalPainelAdmin" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 dark:hover:text-white" aria-label="Fechar">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
</div>

<!-- Modal Email Zoho -->
<div id="modalEmailZoho" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg max-w-md w-full p-6 relative">
    <h3 class="text-xl font-bold mb-4 text-blue-600 dark:text-yellow-400">Dados Zoho Mail</h3>

    <?php if (!empty($usuarioDados['emailzoho']) && !empty($usuarioDados['senhazoho'])): ?>
      <div class="mb-4">
        <label class="block font-medium mb-1">Email Zoho:</label>
        <div class="flex gap-2">
          <input type="text" readonly value="<?= htmlspecialchars($usuarioDados['emailzoho']) ?>" id="emailZohoInput" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-white" />
          <button onclick="copyToClipboard('emailZohoInput')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Copiar</button>
        </div>
      </div>
      <div class="mb-6">
        <label class="block font-medium mb-1">Senha Zoho:</label>
        <div class="flex gap-2">
          <input type="text" readonly value="<?= htmlspecialchars($usuarioDados['senhazoho']) ?>" id="senhaZohoInput" class="flex-1 p-2 border rounded dark:bg-gray-700 dark:text-white" />
          <button onclick="copyToClipboard('senhaZohoInput')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Copiar</button>
        </div>
      </div>


      <!-- Botões de Download -->
<!-- Botões de Download -->
<div class="flex justify-center gap-4 mt-6">

  <a href="https://play.google.com/store/apps/details?id=com.zoho.mail" target="_blank">
    <img src="images/playstore.png" alt="Google Play" class="h-12 hover:scale-105 transition-transform" />
  </a>
  <a href="https://apps.apple.com/br/app/zoho-mail-e-mail-e-calend%C3%A1rio/id909262651" target="_blank">
    <img src="images/appstore.png" alt="Apple Store" class="h-12 hover:scale-105 transition-transform" />
  </a>
</div>

    <?php else: ?>
      <p class="text-center text-red-600 dark:text-red-400 font-semibold mb-6">
        Você não possui plano Zoho Mail ativo.<br>
        Para contratar, entre em contato: <br>
        <a href="https://wa.me/5524981325219" target="_blank" class="inline-flex items-center gap-2 text-green-600 dark:text-green-400 font-bold hover:underline">
          <img src="images/whatsapp.png" alt="WhatsApp" class="w-6 h-6 inline-block" /> (24) 98132-5219
        </a>
      </p>

      <!-- Botões de Download também aparecem mesmo se não tiver plano -->
      <div class="flex justify-center gap-4 mt-6">
        <a href="https://play.google.com/store/apps/details?id=com.zoho.mail" target="_blank">
          <img src="images/playstore.png" alt="Google Play" class="h-12 hover:scale-105 transition-transform" />
        </a>
        <a href="https://apps.apple.com/br/app/zoho-mail-e-mail-e-calend%C3%A1rio/id909262651" target="_blank">
          <img src="images/appstore.png" alt="Apple Store" class="h-12 hover:scale-105 transition-transform" />
        </a>
      </div>
    <?php endif; ?>

    <!-- Botão Fechar -->
    <button id="closeModalEmailZoho" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 dark:hover:text-white" aria-label="Fechar">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
</div>



<!-- Modal de Manutenção -->
<div id="modalManutencao" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg max-w-md w-full text-center border border-yellow-500">
    <h2 class="text-2xl font-bold text-yellow-600 dark:text-yellow-400 mb-4">🚧 Em Manutenção Constante</h2>
    <p class="text-gray-800 dark:text-white mb-6">
      Nosso sistema está em constante manutenção e melhorias.<br>
      Pode haver atualizações frequentes ou instabilidades temporárias.
    </p>
    <button id="btnFecharManutencao" class="px-6 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded font-bold transition">
      Entendi
    </button>
  </div>
</div>


<!-- Modal Mind7 -->
<div id="modalMind7" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl max-w-md w-full p-6 relative border border-yellow-500 dark:border-yellow-400">
    <h3 class="text-2xl font-extrabold mb-6 text-yellow-600 dark:text-yellow-400 text-center">
      Acesso ao Painel kOffice
    </h3>

    <!-- Verificação de dados diretamente em usuarios -->
    <?php if (!empty($usuarioDados['emailmind7']) && !empty($usuarioDados['senhamind7'])): ?>
      <div class="mb-4">
        <label class="block font-semibold text-sm mb-1 text-gray-700 dark:text-gray-300">Email:</label>
        <div class="flex gap-2">
          <input type="text" readonly value="<?= htmlspecialchars($usuarioDados['emailmind7']) ?>" id="emailMind7" class="flex-1 p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-800 dark:text-white">
          <button onclick="copyToClipboard('emailMind7')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition">Copiar</button>
        </div>
      </div>

      <div class="mb-6">
        <label class="block font-semibold text-sm mb-1 text-gray-700 dark:text-gray-300">Senha:</label>
        <div class="flex gap-2">
          <input type="text" readonly value="<?= htmlspecialchars($usuarioDados['senhamind7']) ?>" id="senhaMind7" class="flex-1 p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-800 dark:text-white">
          <button onclick="copyToClipboard('senhaMind7')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition">Copiar</button>
        </div>
      </div>

      <a href="https://mind-7.org/acesso/" target="_blank" class="block text-center bg-green-600 hover:bg-green-700 text-white font-bold text-lg px-6 py-3 rounded-lg transition">
        Acessar Painel kOffice 
      </a>

    <!-- Fallback: Verificação na tabela painel_investigativo -->
    <?php elseif (!empty($mind7Dados)): ?>
      <div class="mb-4">
        <label class="block font-semibold text-sm mb-1 text-gray-700 dark:text-gray-300">Email:</label>
        <div class="flex gap-2">
          <input type="text" readonly value="<?= htmlspecialchars($mind7Dados['email']) ?>" id="emailMind7" class="flex-1 p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-800 dark:text-white">
          <button onclick="copyToClipboard('emailMind7')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition">Copiar</button>
        </div>
      </div>

      <div class="mb-6">
        <label class="block font-semibold text-sm mb-1 text-gray-700 dark:text-gray-300">Senha:</label>
        <div class="flex gap-2">
          <input type="text" readonly value="<?= htmlspecialchars($mind7Dados['senha']) ?>" id="senhaMind7" class="flex-1 p-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-800 dark:text-white">
          <button onclick="copyToClipboard('senhaMind7')" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition">Copiar</button>
        </div>
      </div>

      <a href="https://mind-7.org/acesso/" target="_blank" class="block text-center bg-green-600 hover:bg-green-700 text-white font-bold text-lg px-6 py-3 rounded-lg transition">
        Acessar Painel kOffice 
      </a>

    <!-- Nenhum dado disponível -->
    <?php else: ?>
      <p class="text-center text-red-600 dark:text-red-400 font-semibold mb-6 text-base leading-relaxed">
        Você ainda não possui acesso ao Painel kOffice.<br>
        Adquira seu plano por apenas <strong class="text-yellow-600 dark:text-yellow-400">R$45,00</strong> por mês e aproveite os recursos exclusivos.
      </p>

      <a href="https://wa.me/5524981325219" target="_blank" class="flex items-center justify-center gap-3 bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-6 py-3 rounded-lg transition">
        <img src="images/whatsapp.png" alt="WhatsApp" class="w-6 h-6" />
        Comprar via WhatsApp
      </a>
    <?php endif; ?>

    <!-- Botão Fechar -->
    <button id="closeModalMind7" class="absolute top-3 right-3 text-gray-500 hover:text-red-600 dark:hover:text-red-400 transition" aria-label="Fechar">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
</div>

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
  window.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalManutencao');
    const btnFechar = document.getElementById('btnFecharManutencao');

    // Verifica se o modal já foi exibido nesta sessão
    if (!sessionStorage.getItem('modalManutencaoExibido')) {
      modal.classList.remove('hidden');
      sessionStorage.setItem('modalManutencaoExibido', 'true'); // Marca como exibido
    }

    // Fecha ao clicar no botão
    btnFechar.addEventListener('click', () => {
      modal.classList.add('hidden');
    });

    // Fecha ao clicar fora
    modal.addEventListener('click', e => {
      if (e.target === modal) {
        modal.classList.add('hidden');
      }
    });
  });
</script>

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


<!-- Lucide Icon Loader -->
 <script>
  // Modal Mind7
  const btnMind7Modal = document.getElementById('btnMind7Modal');
  const modalMind7 = document.getElementById('modalMind7');
  const closeModalMind7 = document.getElementById('closeModalMind7');

  btnMind7Modal.addEventListener('click', () => {
    modalMind7.classList.remove('hidden');
  });

  closeModalMind7.addEventListener('click', () => {
    modalMind7.classList.add('hidden');
  });

  modalMind7.addEventListener('click', (e) => {
    if (e.target === modalMind7) {
      modalMind7.classList.add('hidden');
    }
  });

  function copyToClipboard(elementId) {
    const input = document.getElementById(elementId);
    input.select();
    input.setSelectionRange(0, 99999); // mobile compatibility
    navigator.clipboard.writeText(input.value).then(() => {
      alert('Copiado para a área de transferência!');
    });
  }
</script>

<script>
  lucide.createIcons();

  // Modal Painel Administrativo
  const btnPainelAdmin = document.getElementById('btnPainelAdmin');
  const modalPainelAdmin = document.getElementById('modalPainelAdmin');
  const closeModalPainelAdmin = document.getElementById('closeModalPainelAdmin');

  btnPainelAdmin.addEventListener('click', () => {
    modalPainelAdmin.classList.remove('hidden');
  });

  closeModalPainelAdmin.addEventListener('click', () => {
    modalPainelAdmin.classList.add('hidden');
  });

  modalPainelAdmin.addEventListener('click', e => {
    if(e.target === modalPainelAdmin){
      modalPainelAdmin.classList.add('hidden');
    }
  });

  // Modal Email Zoho
  const btnEmailZoho = document.getElementById('btnEmailZoho');
  const modalEmailZoho = document.getElementById('modalEmailZoho');
  const closeModalEmailZoho = document.getElementById('closeModalEmailZoho');

  btnEmailZoho.addEventListener('click', () => {
    modalEmailZoho.classList.remove('hidden');
  });

  closeModalEmailZoho.addEventListener('click', () => {
    modalEmailZoho.classList.add('hidden');
  });

  modalEmailZoho.addEventListener('click', e => {
    if(e.target === modalEmailZoho){
      modalEmailZoho.classList.add('hidden');
    }
  });

  // Função para copiar texto
  function copyToClipboard(elementId) {
    const input = document.getElementById(elementId);
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
      alert('Copiado para a área de transferência!');
    });
  }
</script>

<?php include 'footer.php'; ?>
