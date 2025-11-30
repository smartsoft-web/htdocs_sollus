<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'conexao.php'; // ajuste o caminho se necessário

// Busca os dados da empresa (pode pegar o primeiro registro, ajuste conforme seu banco)
$nomeEmpresa = "Nome da Empresa"; // default
$logoEmpresa = "uploads/logos/logo_usuario_4.png"; // default

$queryEmpresa = "SELECT nome_empresa, logo_empresa FROM empresa ORDER BY id ASC LIMIT 1";
if ($result = $conn->query($queryEmpresa)) {
    if ($row = $result->fetch_assoc()) {
        $nomeEmpresa = $row['nome_empresa'] ?: $nomeEmpresa;
        if (!empty($row['logo_empresa']) && file_exists($row['logo_empresa'])) {
            $logoEmpresa = $row['logo_empresa'];
        }
    }
    $result->close();
}

$usuario_logado = isset($_SESSION['usuario_id']);
$nome_usuario = $_SESSION['usuario_nome'] ?? '';

// Verifica cookie de modo escuro
$modo_escuro = false;
if (isset($_COOKIE['modo_escuro']) && $_COOKIE['modo_escuro'] === '1') {
    $modo_escuro = true;
}
?>

<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Instituto Sollus Ocidental</title>
  <meta name="description" content="Instituto Sollus Ocidental" />
  <meta name="author" content="Instituto Sollus Ocidental" />
  <link rel="icon" href="uploads/logos/logo_usuario_4.png" type="image/png" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            inter: ['Inter', 'sans-serif'],
          },
        },
      },
    };
  </script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* opcional: se quiser escrever em CSS tradicional */
.shrinked {
  padding-top: 0.5rem !important; /* py-2 */
  padding-bottom: 0.5rem !important;
}

  </style>
  <script>
  document.addEventListener("scroll", () => {
    const header = document.getElementById("mainHeader");
    const logo = document.getElementById("logoImg");
    const nome = document.getElementById("nomeEmpresa");

    if (window.scrollY > 50) {
      header.classList.add("py-2");
      header.classList.remove("py-6");

      logo.classList.add("h-8");
      logo.classList.remove("h-12");

      nome.classList.add("text-sm");
      nome.classList.remove("text-base");
    } else {
      header.classList.add("py-6");
      header.classList.remove("py-2");

      logo.classList.add("h-12");
      logo.classList.remove("h-8");

      nome.classList.add("text-base");
      nome.classList.remove("text-sm");
    }
  });
</script>

</head>

<body class="bg-white text-gray-800 dark:bg-gray-900 dark:text-white font-inter">

<!-- Header -->
<header id="mainHeader" 
  class="flex justify-between items-center px-8 py-6 shadow-sm bg-white dark:bg-gray-900 fixed top-0 left-0 w-full z-20 transition-all duration-300">
  
  <!-- Apenas Logo -->
<a href="/" aria-label="Página Inicial" class="flex items-center transition-all duration-300">
  <img id="logoImg" src="<?= htmlspecialchars($logoEmpresa) ?>" 
       alt="Logo da <?= htmlspecialchars($nomeEmpresa) ?>" 
       class="h-24 w-auto object-contain transition-all duration-300" />
</a>



  <!-- Mobile Menu Button -->
  <button id="menuToggle" class="sm:hidden" aria-expanded="false" onclick="toggleMenu()">
    <i data-lucide="menu" class="w-7 h-7 text-gray-700 dark:text-gray-200"></i>
  </button>

  <!-- Menu Desktop -->
  <nav class="hidden sm:flex items-center gap-6 text-[13px] font-light uppercase tracking-widest text-gray-700 dark:text-gray-300">
    <a href="index.php" class="transition-colors duration-300 hover:text-blue-600 dark:hover:text-yellow-400">Início</a>
    <a href="index.php#tecnologia" class="transition-colors duration-300 hover:text-blue-600 dark:hover:text-yellow-400">Empresa</a>
    <a href="lista_licitacoes.php" class="transition-colors duration-300 hover:text-blue-600 dark:hover:text-yellow-400">Editais</a>
    <a href="transparencia.php" class="transition-colors duration-300 hover:text-blue-600 dark:hover:text-yellow-400">Transparência</a>
    <a href="ver_vagas.php" class="transition-colors duration-300 hover:text-blue-600 dark:hover:text-yellow-400">Vagas</a>
    <a href="index.php#contato" class="transition-colors duration-300 hover:text-blue-600 dark:hover:text-yellow-400">Contato</a>

    <?php if (!$usuario_logado): ?>
      <!-- Botão de Acesso -->
      <div class="relative" id="acessoMenuContainer">
        <button id="btnAcesso"
          class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-widest
                 bg-blue-600 text-white hover:bg-blue-700 transition
                 dark:bg-yellow-500 dark:text-gray-900 dark:hover:bg-yellow-600">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
          Acesso
          <i data-lucide="chevron-down" class="w-3 h-3"></i>
        </button>

        <div id="submenuAcesso"
          class="absolute right-0 mt-2 w-56 rounded-xl shadow-lg 
                 bg-white/95 dark:bg-gray-800/95 backdrop-blur-md
                 hidden flex-col z-50">
          <a href="login.php" class="block px-4 py-2 text-[13px] font-light tracking-wide text-gray-700 dark:text-gray-200 hover:bg-gray-100/70 dark:hover:bg-gray-700/70">
            Acesso Usuário
          </a>
          <a href="login_fornecedor.php" class="block px-4 py-2 text-[13px] font-light tracking-wide text-gray-700 dark:text-gray-200 hover:bg-gray-100/70 dark:hover:bg-gray-700/70">
            Acesso Fornecedor
          </a>
          <a href="login_medico.php" class="block px-4 py-2 text-[13px] font-light tracking-wide text-gray-700 dark:text-gray-200 hover:bg-gray-100/70 dark:hover:bg-gray-700/70">
            Acesso Profissional
          </a>
        </div>
      </div>
    <?php endif; ?>
  </nav>
</header>


<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btnAcesso = document.getElementById('btnAcesso');
    const submenu = document.getElementById('submenuAcesso');
    const container = document.getElementById('acessoMenuContainer');

    function abrirMenu() {
      submenu.classList.remove('hidden');
      btnAcesso.setAttribute('aria-expanded', 'true');
    }

    function fecharMenu() {
      submenu.classList.add('hidden');
      btnAcesso.setAttribute('aria-expanded', 'false');
    }

    let timeout;

    // Quando mouse entra no botão ou no submenu, abre
    container.addEventListener('mouseenter', () => {
      clearTimeout(timeout);
      abrirMenu();
    });

    // Quando mouse sai do botão e submenu, fecha após um delay (pra suavizar)
    container.addEventListener('mouseleave', () => {
      timeout = setTimeout(() => {
        fecharMenu();
      }, 200); // 200ms de delay para evitar sumir rápido demais
    });
  });
</script>



<script>
  // Fecha o menu se clicar fora
  document.addEventListener('click', function(event) {
    var menu = document.getElementById('userMenu');
    var button = document.getElementById('userMenuButton');
    if (menu && button && !button.contains(event.target) && !menu.contains(event.target)) {
      menu.classList.add('hidden');
    }
  });
  lucide.createIcons();
</script>



</header>

<!-- Menu Mobile -->
<div id="mobileMenu" class="fixed top-0 right-0 bg-white dark:bg-gray-800 w-64 h-full z-30 p-6 shadow-lg hidden sm:hidden">
  <div class="flex justify-end mb-4">
    <i data-lucide="x" class="w-8 h-8 cursor-pointer" onclick="toggleMenu()"></i>
  </div>
  <ul class="space-y-4 text-gray-800 dark:text-white">
    <li><a href="index.php#hero">Início</a></li>
    <li><a href="index.php#tecnologia">Empresa</a></li>
    <li><a href="lista_licitacoes.php">Editais</a></li>
    <li><a href="transparencia.php">Transparência</a></li>
    <li><a href="ver_vagas.php">Vagas</a></li>
    <li><a href="index.php#contato">Contato</a></li>

    <?php if (!$usuario_logado): ?>
      <!-- Usuário não logado -->
      <li>
        <button onclick="toggleSubmenu()" 
          class="w-full flex justify-between items-center gap-2 font-bold px-4 py-2 rounded-lg transition
                 bg-blue-600 text-white hover:bg-blue-700
                 dark:bg-yellow-500 dark:text-gray-900 dark:hover:bg-yellow-600">
          <span class="flex items-center gap-2">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            Acesso
          </span>
          <i data-lucide="chevron-down" class="w-4 h-4"></i>
        </button>

        <!-- Submenu Mobile -->
        <ul id="submenuMobile" class="hidden mt-2 ml-4 space-y-2">
          <li>
            <a href="login.php" class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
              Acesso Usuário
            </a>
          </li>
          <li>
            <a href="login_fornecedor.php" class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
              Acesso Fornecedor
            </a>
          </li>
          <li>
            <a href="login_medico.php" class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
              Acesso Profissional
            </a>
          </li>
        </ul>
      </li>
    <?php else: ?>
      <!-- Usuário logado -->
      <li class="flex items-center gap-2 font-semibold text-blue-700 dark:text-yellow-300">
        <i data-lucide="user" class="w-4 h-4"></i>
        <?= htmlspecialchars($nome_usuario) ?>
      </li>
      <li>
        <a href="redirecionar_painel.php" class="flex items-center gap-2 font-semibold hover:underline">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>Painel
        </a>
      </li>
      <li>
        <a href="alterar_usuario_senha.php" class="flex items-center gap-2 font-semibold hover:underline">
          <i data-lucide="settings" class="w-4 h-4"></i>Editar Conta
        </a>
      </li>
      <li>
        <a href="logout.php" class="flex items-center gap-2 font-semibold text-red-600 dark:text-red-400 hover:underline">
          <i data-lucide="log-out" class="w-4 h-4"></i>Sair
        </a>
      </li>
    <?php endif; ?>
  </ul>
</div>

<script>
function toggleSubmenu() {
  const submenu = document.getElementById('submenuMobile');
  submenu.classList.toggle('hidden');
}
</script>



<!-- Botão WhatsApp -->
<button id="whatsappButton" 
  onclick="window.location.href='https://wa.me/5514334879000'" 
  class="fixed bottom-20 right-5 bg-blue-600 dark:bg-yellow-500 text-white dark:text-black p-3 rounded-full shadow z-50 flex items-center justify-center transition">
  <img src="images/whatsapp.png" alt="WhatsApp" class="h-6 w-6" />
</button>

<!-- Botão Modo Escuro -->
<button id="contrastToggle" onclick="toggleContrast()" 
  class="fixed bottom-5 right-5 bg-blue-600 dark:bg-yellow-500 text-white dark:text-black p-3 rounded-full shadow z-50 flex items-center justify-center transition">
  <!-- Sol -->
  <svg id="iconSun" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="5" stroke-linecap="round" stroke-linejoin="round"/>
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M16.36 16.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M16.36 7.64l1.42-1.42"/>
  </svg>

  <!-- Lua -->
  <svg id="iconMoon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 0111.21 3 7 7 0 0021 12.79z"/>
  </svg>
</button>

<!-- Scripts -->
<script>
  // Menu Mobile
  function toggleMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
  }

  // Modo Escuro
function toggleContrast() {
  const html = document.documentElement;
  const isDark = html.classList.toggle('dark');

  // Define cookie por 30 dias
  document.cookie = "modo_escuro=" + (isDark ? "1" : "0") + "; path=/; max-age=" + (60 * 60 * 24 * 30);
  
  updateIcons(isDark);
}


  function updateIcons(isDark = null) {
    const dark = isDark !== null ? isDark : document.documentElement.classList.contains('dark');
    document.getElementById('iconSun')?.classList.toggle('hidden', dark);
    document.getElementById('iconMoon')?.classList.toggle('hidden', !dark);
  }

  document.addEventListener('DOMContentLoaded', () => {
    const prefereDark = localStorage.getItem('modo_escuro') === '1';
    if (prefereDark) document.documentElement.classList.add('dark');
    updateIcons();
    lucide.createIcons(); // Ativa os ícones
  });
</script>
