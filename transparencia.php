<?php
session_start();
include 'conexao.php';

$logoPath = 'images/logo.png';
$nomeEmpresa = "SOLLUS OCIDENTAL";

$sql = "SELECT logo_empresa, nome_empresa FROM empresa ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    if (!empty($row['logo_empresa']) && file_exists('uploads/logos/' . $row['logo_empresa'])) {
        $logoPath = 'uploads/logos/' . $row['logo_empresa'];
    }
    if (!empty($row['nome_empresa'])) {
        $nomeEmpresa = $row['nome_empresa'];
    }
}

// Busca arquivos de transparência
$query = "SELECT * FROM transparencia ORDER BY data_upload DESC";
$arquivos = $conn->query($query);

include 'header.php';
?>

<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-green-100 dark:from-gray-900 dark:to-gray-800">
  <div class="w-full max-w-6xl bg-white dark:bg-gray-900 rounded-xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

    <!-- Lado esquerdo -->
    <div class="bg-gradient-to-br from-blue-600 to-green-500 text-white p-10 hidden md:flex flex-col justify-center">
      <h2 class="text-3xl font-bold mb-4">
        Transparência<br>
        <span class="text-white"><?= htmlspecialchars($nomeEmpresa) ?></span>
      </h2>
      <p class="text-sm leading-relaxed">
        Aqui você encontra documentos e informações públicas disponibilizadas pela nossa instituição.
      </p>
    </div>

    <!-- Lado direito -->
    <div class="p-8 sm:p-10 space-y-5">
      <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Documentos Disponíveis</h2>

      <?php if ($arquivos->num_rows > 0): ?>
        <?php while($doc = $arquivos->fetch_assoc()): ?>
          <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-lg shadow flex justify-between items-center">
            <div>
              <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                <?= htmlspecialchars($doc['titulo']) ?>
              </h3>
              <p class="text-sm text-gray-500 dark:text-gray-400">
                <?= nl2br(htmlspecialchars($doc['descricao'])) ?>
              </p>
              <span class="text-xs text-gray-400">Enviado em <?= date("d/m/Y H:i", strtotime($doc['data_upload'])) ?></span>
            </div>
            <a href="uploads/<?= urlencode($doc['arquivo']) ?>" target="_blank"
              class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md">
              📄 Visualizar
            </a>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-gray-600 dark:text-gray-400">Nenhum documento disponível no momento.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
