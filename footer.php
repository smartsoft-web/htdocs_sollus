<?php
if (!isset($conn)) {
  include 'conexao.php';
}

$telefone = '(14) 33487-9000';
$endereco = 'Praça Nossa Senhora da Conceição, n° 75, Sobreloja 22 Centro, Queimados/RJ – CEP 26.325-380';
$cnpj = '14.334.879/0001-12';

if (isset($_SESSION['usuario_id'])) {
  $stmt = $conn->prepare("SELECT telefone, endereco, cnpj FROM empresa WHERE usuario_id = ?");
  $stmt->bind_param("i", $_SESSION['usuario_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  $empresa = $result->fetch_assoc();

  if ($empresa) {
    $telefone = $empresa['telefone'] ?: $telefone;
    $endereco = $empresa['endereco'] ?: $endereco;
    $cnpj = $empresa['cnpj'] ?: $cnpj;
  }
}
?>

<!-- Section: Entre em Contato -->


<!-- Rodapé Minimalista -->
<footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 py-6">
  <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">

    <!-- Nome da Empresa -->
    <div class="text-center sm:text-left">
      <p class="text-sm text-gray-600 dark:text-gray-300">
        &copy; <?= date('Y'); ?> Instituto Sollus Ocidental. Todos os direitos reservados.
      </p>
    </div>

    <!-- Ícones de Contato e Redes -->
    <div class="flex items-center space-x-6">
      <!-- WhatsApp -->
      <?php if ($telefone !== 'Não informado'): ?>
        <a href="https://wa.me/55<?= preg_replace('/\D/', '', $telefone) ?>" 
           target="_blank" rel="noopener noreferrer" 
           aria-label="WhatsApp"
           class="text-gray-600 hover:text-green-500 transition">
          <i data-lucide="phone" class="w-5 h-5"></i>
        </a>
      <?php endif; ?>

      <!-- Instagram -->
      <a href="https://www.instagram.com/institutosollusoc/" 
         target="_blank" rel="noopener noreferrer" 
         aria-label="Instagram"
         class="text-gray-600 hover:text-pink-500 transition">
        <i data-lucide="instagram" class="w-5 h-5"></i>
      </a>

      <!-- Endereço - Google Maps -->
      <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($endereco) ?>"
         target="_blank" rel="noopener noreferrer"
         aria-label="Endereço"
         class="text-gray-600 hover:text-blue-500 transition">
        <i data-lucide="map-pin" class="w-5 h-5"></i>
      </a>
    </div>

    <!-- CNPJ -->
    <div class="text-xs text-gray-500 dark:text-gray-400">
      CNPJ: <?= htmlspecialchars($cnpj) ?>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script>
  lucide.createIcons();

  function toggleMenu() {
    const menu = document.getElementById('mobileMenu');
    const toggleBtn = document.getElementById('menuToggle');
    const isOpen = menu.classList.toggle('hidden') === false;
    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  }

  function toggleContrast() {
    document.documentElement.classList.toggle('dark');
  }

  gsap.from("header", { duration: 1, y: -50, opacity: 0, ease: "power4.out" });
  gsap.from("#hero h1", { duration: 1.2, y: 50, opacity: 0, delay: 0.5 });
  gsap.from("#hero p", { duration: 1.2, y: 50, opacity: 0, delay: 0.7 });
  gsap.from("#hero a", { duration: 1.2, y: 50, opacity: 0, delay: 0.9 });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
</body>
</html>
