<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$documento_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($documento_id <= 0) {
    die("Documento inválido.");
}

// Buscar o documento do usuário
$stmtDoc = $conn->prepare("SELECT titulo, conteudo FROM documentos WHERE id = ? AND usuario_id = ?");
$stmtDoc->bind_param("ii", $documento_id, $usuario_id);
$stmtDoc->execute();
$resultDoc = $stmtDoc->get_result();

if ($resultDoc->num_rows === 0) {
    die("Documento não encontrado ou você não tem permissão para visualizá-lo.");
}

$documento = $resultDoc->fetch_assoc();

// Buscar dados da empresa para header
$stmtEmpresa = $conn->prepare("SELECT nome_empresa, cnpj, endereco, logo_empresa FROM empresa WHERE usuario_id = ? LIMIT 1");
$stmtEmpresa->bind_param("i", $usuario_id);
$stmtEmpresa->execute();
$resultEmpresa = $stmtEmpresa->get_result();
$empresa = $resultEmpresa->fetch_assoc();

if (!$empresa) {
    $empresa = [
        'nome_empresa' => 'Nome da Empresa Não Encontrado',
        'cnpj' => '',
        'endereco' => '',
        'logo_empresa' => ''
    ];
}

// Preparar logo em base64
$logoBase64 = '';
if (!empty($empresa['logo_empresa'])) {
    $logoPath = __DIR__ . '/uploads/logos/' . $empresa['logo_empresa'];
    if (file_exists($logoPath)) {
        $type = pathinfo($logoPath, PATHINFO_EXTENSION);
        $data = file_get_contents($logoPath);
        $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Visualizar Documento - <?= htmlspecialchars($documento['titulo']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>

    <style>
      .document-content {
        font-family: 'Georgia', serif;
        line-height: 1.7;
        max-width: 700px;
        margin: 0 auto;
      }
      .page-break {
        page-break-before: always;
        break-before: always;
      }
      .document-content > * {
        page-break-inside: avoid;
        break-inside: avoid;
      }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col items-center p-6">

    <div class="max-w-4xl w-full bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
        <header class="text-center mb-8">
            <?php if ($logoBase64): ?>
                <img src="<?= $logoBase64 ?>" alt="Logo Empresa" class="mx-auto mb-6 max-h-28 rounded-lg shadow-md" />
            <?php endif; ?>
            <h1 class="text-4xl font-extrabold mb-2 tracking-tight text-blue-700 dark:text-yellow-400"><?= htmlspecialchars($empresa['nome_empresa']) ?></h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 font-medium"><?= htmlspecialchars($empresa['endereco']) ?></p>
            <p class="text-sm text-gray-600 dark:text-gray-400 font-medium mb-4">CNPJ: <?= htmlspecialchars($empresa['cnpj']) ?></p>
            <hr class="border-gray-300 dark:border-gray-700" />
        </header>

        <section class="mb-12">
            <h2 class="text-3xl font-semibold text-center mb-6 text-gray-800 dark:text-gray-200">
                <?= htmlspecialchars($documento['titulo']) ?>
            </h2>
            <article id="documentoContent" class="document-content prose prose-indigo dark:prose-invert mx-auto px-4">
                <?= $documento['conteudo'] ?>
            </article>
        </section>

        <footer class="flex justify-center gap-4">
            <button
                id="btnDownloadPdf"
                class="bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 text-white font-semibold px-6 py-3 rounded-lg shadow transition duration-200"
                type="button"
                aria-label="Baixar documento em PDF"
            >
                Baixar PDF
            </button>
            <a href="documento_licitacao.php" 
               class="bg-gray-600 hover:bg-gray-700 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition duration-200"
               aria-label="Voltar para a lista de documentos"
            >
                Voltar
            </a>
        </footer>
    </div>

    <script>
      document.getElementById('btnDownloadPdf').addEventListener('click', () => {
        const pdfContainer = document.createElement('div');
        pdfContainer.style.padding = '20mm';
        pdfContainer.style.fontFamily = 'Georgia, serif';
        pdfContainer.style.color = '#000';
        pdfContainer.style.boxSizing = 'border-box';
        pdfContainer.style.maxWidth = '700px';
        pdfContainer.style.margin = 'auto';

        pdfContainer.innerHTML = `
          <header style="text-align:center; margin-bottom: 20px;">
            <?= $logoBase64 ? '<img src="' . $logoBase64 . '" style="max-width:120px; margin-bottom:10px; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);" alt="Logo Empresa" />' : '' ?>
            <h2 style="margin-top:10px; margin-bottom:5px; font-weight: 700; color: #2c5282;">
              <?= addslashes(htmlspecialchars($empresa['nome_empresa'])) ?>
            </h2>
            <hr style="border-color: #cbd5e0; margin-bottom: 20px;" />
          </header>
          <main style="margin-bottom: 30px;">
            ${document.getElementById('documentoContent').innerHTML}
          </main>
          <footer style="text-align:center; font-size:12px; color:#555; border-top:1px solid #ccc; padding-top:8px;">
            <?= addslashes(htmlspecialchars($empresa['endereco'])) ?> - CNPJ: <?= addslashes(htmlspecialchars($empresa['cnpj'])) ?>
          </footer>
        `;

        const opt = {
          margin:       [10, 10, 25, 10], // bottom maior para rodapé
          filename:     "<?= addslashes(htmlspecialchars($documento['titulo'])) ?>.pdf",
          image:        { type: 'jpeg', quality: 0.98 },
          html2canvas:  { scale: 2, dpi: 192, logging: false, scrollX: 0, scrollY: 0, windowWidth: document.documentElement.offsetWidth },
          jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' },
          pagebreak:    { mode: ['css', 'legacy'], before: '.page-break' },
          // Aqui vem a mágica para rodapé e numeração
          jsPDF: {
            unit: 'mm',
            format: 'a4',
            orientation: 'portrait',
            putOnlyUsedFonts:true,
            floatPrecision: 16
          },
          html2canvas: {
            scale: 2,
            dpi: 192,
            logging: false,
            scrollX: 0,
            scrollY: 0,
            windowWidth: document.documentElement.offsetWidth
          }
        };

        html2pdf()
          .set(opt)
          .from(pdfContainer)
          .toPdf()
          .get('pdf')
          .then(function (pdf) {
            const totalPages = pdf.internal.getNumberOfPages();
            const pageHeight = pdf.internal.pageSize.getHeight();

            for (let i = 1; i <= totalPages; i++) {
              pdf.setPage(i);

              // Rodapé texto
              pdf.setFontSize(9);
              pdf.setTextColor(100);
              const footerText = "<?= addslashes(htmlspecialchars($empresa['endereco'])) ?> - CNPJ: <?= addslashes(htmlspecialchars($empresa['cnpj'])) ?>";
              pdf.text(footerText, pdf.internal.pageSize.getWidth() / 2, pageHeight - 10, { align: 'center' });

              // Numeração da página
              const pageNumberText = `Página ${i} de ${totalPages}`;
              pdf.text(pageNumberText, pdf.internal.pageSize.getWidth() - 20, pageHeight - 10);
            }
          })
          .save();
      });
    </script>

</body>
</html>
