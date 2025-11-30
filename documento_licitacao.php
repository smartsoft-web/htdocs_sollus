<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

include 'header.php';
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT nome_empresa, cnpj, endereco, logo_empresa FROM empresa WHERE usuario_id = ? LIMIT 1");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$empresa = $result->fetch_assoc();

if (!$empresa) {
  $empresa = [
    'nome_empresa' => 'Nome da Empresa Não Encontrado',
    'cnpj' => '',
    'endereco' => '',
    'logo_empresa' => ''
  ];
}

$logoBase64 = '';
if (!empty($empresa['logo_empresa'])) {
  $logoPath = __DIR__ . '/uploads/logos/' . $empresa['logo_empresa'];
  if (file_exists($logoPath)) {
    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
    $data = file_get_contents($logoPath);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
  }
}

$documentos = $conn->prepare("SELECT id, titulo, conteudo FROM documentos WHERE usuario_id = ? ORDER BY criado_em DESC");
$documentos->bind_param("i", $usuario_id);
$documentos->execute();
$resultDocs = $documentos->get_result();
$listaDocumentos = $resultDocs->fetch_all(MYSQLI_ASSOC);

// Consulta para saber se há documentos na lixeira
$stmtLixeira = $conn->prepare("SELECT COUNT(*) AS total FROM lixeira_documentos WHERE usuario_id = ?");
$stmtLixeira->bind_param("i", $usuario_id);
$stmtLixeira->execute();
$resultLixeira = $stmtLixeira->get_result();
$rowLixeira = $resultLixeira->fetch_assoc();
$totalLixeira = (int)$rowLixeira['total'];

// Definir se o botão estará desabilitado
$botaoDesabilitado = ($totalLixeira === 0);
?>

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet" />

<section class="max-w-4xl mx-auto p-6 mt-10 bg-white dark:bg-gray-900 rounded-lg shadow-lg text-gray-800 dark:text-white">
  <h1 class="text-2xl font-bold mb-6 text-center">Gerador de Documentos</h1>
  
  <!-- BOTÃO GPT -->
  <div class="mb-6 text-center">
    <p class="text-sm font-semibold mb-2 text-gray-800 dark:text-gray-100">Faça documentos com a inteligência artificial. Clique aqui para usar o ChatGPT</p>
    <a href="https://chat.openai.com" target="_blank" class="inline-flex items-center px-6 py-2 bg-gray-900 text-white rounded shadow hover:bg-gray-700 transition">
      <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/ChatGPT_logo.svg" alt="ChatGPT" class="w-6 h-6 mr-2">
      Usar ChatGPT
    </a>
  </div>

  <div class="max-w-4xl mx-auto flex justify-end mt-4 px-6">
  <button 
    <?php if ($botaoDesabilitado) echo 'disabled'; ?> 
    onclick="if(!this.disabled) abrirLixeira()" 
    class="flex items-center gap-2 px-4 py-2 rounded shadow transition
      <?= $botaoDesabilitado 
          ? 'bg-red-400 text-gray-300 cursor-not-allowed' 
          : 'bg-red-600 hover:bg-red-700 text-white' ?>">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7L5 7M6 7V19C6 20.1 6.9 21 8 21H16C17.1 21 18 20.1 18 19V7M9 7V4H15V7" />
    </svg>
    Lixeira
  </button>
</div>

  <div class="mb-4">
    <label for="titulo" class="block mb-1 font-semibold">Título do Documento:</label>
    <input type="text" id="titulo" placeholder="Ex: Proposta Comercial - 2025" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white" />
  </div>

  <label class="block mb-1 font-semibold">Conteúdo do Documento:</label>
  <div id="editor" class="bg-white dark:bg-gray-800 text-black dark:text-white min-h-[300px] p-4 border rounded mb-6"></div>

  <div class="flex gap-4">
    <button onclick="salvarDocumento()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow-md">Salvar Documento</button>
  </div>
</section>

<section class="max-w-4xl mx-auto mt-10 px-4 pb-10"> 
  <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Meus Documentos</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <?php foreach ($listaDocumentos as $doc): ?>
      <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-bold text-blue-700 dark:text-yellow-400 mb-2"><?= htmlspecialchars($doc['titulo']) ?></h3>
        <div class="text-sm text-gray-700 dark:text-gray-300 mb-3 overflow-y-auto max-h-48">
          <?= $doc['conteudo'] ?>
        </div>
        <div class="flex justify-between items-center gap-2">
          <button onclick="abrirModalVisualizar(<?= $doc['id'] ?>)" class="text-sm text-white bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded">Visualizar</button>

          <button onclick="abrirModalEditar(<?= $doc['id'] ?>)" class="text-sm bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Editar</button>
          <button onclick="moverParaLixeira(<?= $doc['id'] ?>)" class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Mover para Lixeira</button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<!-- Modal Visualizar Documento -->
<div id="modalVisualizar" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
  <div class="bg-white dark:bg-gray-900 w-full max-w-2xl rounded-lg shadow-lg relative overflow-auto" style="max-height: 90vh;">
    <button onclick="fecharModalVisualizar()" class="absolute top-2 right-2 text-gray-600 dark:text-gray-300 hover:text-red-600 text-lg font-bold">
      ✖
    </button>
    <div class="p-6">
      <h2 id="visualizarTitulo" class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Título do Documento</h2>
      <article id="visualizarConteudo" class="prose prose-indigo dark:prose-invert text-sm max-h-[60vh] overflow-y-auto"></article>
      
      <!-- ✅ Botão Baixar PDF -->
      <div class="mt-6 flex justify-end">
        <button id="btnDownloadModalPdf"
          class="bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900 text-white font-semibold px-5 py-2 rounded-lg shadow transition duration-200"
          type="button">
          Baixar PDF
        </button>
      </div>
    </div>
  </div>
</div>


<!-- Modal Editar Documento -->
<div id="modalEditar" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
  <div class="bg-white dark:bg-gray-900 w-full max-w-xl rounded-lg shadow-lg relative overflow-auto" style="max-height: 80vh;">

    <button onclick="fecharModalEditar()" class="absolute top-2 right-2 text-gray-600 dark:text-gray-300 hover:text-red-600">
      ✖
    </button>

    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Editar Documento</h2>

    <label for="editarTitulo" class="block mb-1 font-semibold">Título do Documento:</label>
    <input type="text" id="editarTitulo" class="w-full p-2 mb-4 border rounded dark:bg-gray-700 dark:text-white" />

    <label class="block mb-1 font-semibold">Conteúdo do Documento:</label>
    <div id="editorEditar" class="bg-white dark:bg-gray-800 text-black dark:text-white min-h-[300px] p-4 border rounded mb-6" style="max-height: 50vh; overflow-y: auto;"></div>

<!-- Botões -->
<div class="flex justify-between items-center flex-wrap gap-4 mb-4">
  <button onclick="fecharModalEditar()" class="px-4 py-2 rounded border border-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
    Cancelar
  </button>
  <div class="flex gap-2">
    <button onclick="baixarPdfEditar()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">
      Baixar PDF
    </button>
    <button onclick="salvarEdicao()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
      Salvar Alterações
    </button>
  </div>
</div>


  </div>
</div>


<script>
  // Editor para modal editar
  let editorEditar = null;
  let documentoEditandoId = null;

  // Inicializa o editor do modal após carregar página
  document.addEventListener('DOMContentLoaded', () => {
    editorEditar = new Quill('#editorEditar', {
      theme: 'snow',
      modules: {
        toolbar: [
          [{ 'font': [] }, { 'size': [] }],
          ['bold', 'italic', 'underline'],
          [{ 'color': [] }, { 'background': [] }],
          [{ 'align': [] }],
          ['link', 'image'],
          ['clean']
        ]
      }
    });
  });

  function abrirModalEditar(id) {
    documentoEditandoId = id;

    // Buscar dados do documento para preencher modal
    fetch('buscar_documento.php?id=' + id)
      .then(res => res.json())
      .then(data => {
        if (data.error) {
          alert('Erro ao carregar documento: ' + data.error);
          return;
        }

        document.getElementById('editarTitulo').value = data.titulo;
        editorEditar.root.innerHTML = data.conteudo;

        document.getElementById('modalEditar').classList.remove('hidden');
      })
      .catch(err => {
        alert('Erro inesperado ao carregar documento: ' + err);
      });
  }

  function fecharModalEditar() {
    document.getElementById('modalEditar').classList.add('hidden');
    documentoEditandoId = null;
    document.getElementById('editarTitulo').value = '';
    editorEditar.root.innerHTML = '';
  }

  function salvarEdicao() {
    const titulo = document.getElementById('editarTitulo').value.trim();
    const conteudo = editorEditar.root.innerHTML;

    if (!titulo || !conteudo) {
      alert('Preencha o título e o conteúdo antes de salvar.');
      return;
    }

    const formData = new FormData();
    formData.append('id', documentoEditandoId);
    formData.append('titulo', titulo);
    formData.append('conteudo', conteudo);

    fetch('editar_documento.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      if (data.trim() === 'atualizado') {
        alert('Documento atualizado com sucesso!');
        fecharModalEditar();
        location.reload();
      } else {
        alert('Erro ao atualizar documento: ' + data);
      }
    })
    .catch(err => {
      alert('Erro inesperado: ' + err);
    });
  }
</script>

<!-- MODAL LIXEIRA -->
<div id="modalLixeira" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white dark:bg-gray-900 max-w-3xl w-full p-6 rounded-lg shadow-lg relative">
    <button onclick="fecharLixeira()" class="absolute top-2 right-2 text-gray-600 dark:text-gray-300 hover:text-red-600 font-bold text-xl leading-none">
      ✖
    </button>
    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Itens na Lixeira</h2>
    <div id="conteudoLixeira" class="space-y-4 max-h-[60vh] overflow-y-auto">
      <p class="text-sm text-gray-600 dark:text-gray-300">Carregando documentos da lixeira...</p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
  const quill = new Quill('#editor', {
    theme: 'snow',
    placeholder: 'Digite o conteúdo aqui...',
    modules: {
      toolbar: [
        [{ 'font': [] }, { 'size': [] }],
        ['bold', 'italic', 'underline'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'align': [] }],
        ['link', 'image'],
        ['clean']
      ]
    }
  });

  function salvarDocumento() {
    const titulo = document.getElementById('titulo').value.trim();
    const conteudo = quill.root.innerHTML;
    if (!titulo || !conteudo) {
      alert("Preencha o título e o conteúdo antes de salvar.");
      return;
    }
    const formData = new FormData();
    formData.append('titulo', titulo);
    formData.append('conteudo', conteudo);

    fetch('salvar_documento.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(data => {
      if (data === 'salvo') {
        alert("Documento salvo com sucesso!");
        location.reload();
      } else {
        alert("Erro ao salvar: " + data);
      }
    });
  }

  function moverParaLixeira(id) {
    if (!confirm("Tem certeza que deseja mover este documento para a lixeira?")) return;

    fetch('mover_para_lixeira.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(data => {
      if (data === 'movido') {
        alert("Documento movido para a lixeira.");
        location.reload();
      } else {
        alert("Erro: " + data);
      }
    });
  }

  function abrirLixeira() {
    document.getElementById("modalLixeira").classList.remove("hidden");

    fetch('buscar_lixeira.php')
      .then(res => res.text())
      .then(html => {
        document.getElementById("conteudoLixeira").innerHTML = html;
      });
  }

  function fecharLixeira() {
    document.getElementById("modalLixeira").classList.add("hidden");
  }

  function restaurarDocumento(id) {
    if (!confirm("Deseja restaurar este documento?")) return;

    fetch('restaurar_documento.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(data => {
      if (data === 'restaurado') {
        alert("Documento restaurado com sucesso.");
        abrirLixeira(); // atualiza a lista da lixeira
        location.reload();
      } else {
        alert("Erro: " + data);
      }
    });
  }

  function deletarDocumento(id) {
    if (!confirm("Deseja deletar este documento permanentemente?")) return;

    fetch('deletar_documento.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(data => {
      if (data === 'deletado') {
        alert("Documento deletado!");
        abrirLixeira(); // atualiza a lista da lixeira
        location.reload();
      } else {
        alert("Erro: " + data);
      }
    });
  }
</script>

<script>
function abrirModalVisualizar(id) {
  fetch(`buscar_documento.php?id=${id}`)
    .then(response => {
      if (!response.ok) throw new Error("Erro ao buscar documento");
      return response.json();
    })
    .then(data => {
      document.getElementById('visualizarTitulo').textContent = data.titulo;
      document.getElementById('visualizarConteudo').innerHTML = data.conteudo;
      document.getElementById('modalVisualizar').classList.remove('hidden');
    })
    .catch(error => {
      alert("Não foi possível carregar o documento.");
      console.error(error);
    });
}

function fecharModalVisualizar() {
  document.getElementById('modalVisualizar').classList.add('hidden');
}
</script>
<script>
const empresaInfo = {
  nome: <?= json_encode($empresa['nome_empresa']) ?>,
  endereco: <?= json_encode($empresa['endereco']) ?>,
  cnpj: <?= json_encode($empresa['cnpj']) ?>,
  logo: <?= json_encode($logoBase64) ?>
};
</script>
<script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
<script>
document.getElementById('btnDownloadModalPdf').addEventListener('click', () => {
  const titulo = document.getElementById('visualizarTitulo').textContent.trim();
  const conteudo = document.getElementById('visualizarConteudo').innerHTML;

  const pdfContainer = document.createElement('div');
  pdfContainer.style.padding = '20mm';
  pdfContainer.style.fontFamily = 'Georgia, serif';
  pdfContainer.style.color = '#000';
  pdfContainer.style.boxSizing = 'border-box';
  pdfContainer.style.maxWidth = '700px';
  pdfContainer.style.margin = 'auto';

  pdfContainer.innerHTML = `
    <header style="text-align:center; margin-bottom: 20px;">
      ${empresaInfo.logo ? `<img src="${empresaInfo.logo}" style="max-width:120px; margin-bottom:10px; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);" alt="Logo Empresa" />` : ''}
      <h2 style="margin-top:10px; margin-bottom:5px; font-weight: 700; color: #2c5282;">${empresaInfo.nome}</h2>
      <hr style="border-color: #cbd5e0; margin-bottom: 20px;" />
    </header>
    <main style="margin-bottom: 30px;">${conteudo}</main>
    <footer style="text-align:center; font-size:12px; color:#555; border-top:1px solid #ccc; padding-top:8px;">
      ${empresaInfo.endereco} - CNPJ: ${empresaInfo.cnpj}
    </footer>
  `;

  const opt = {
    margin: [10, 10, 25, 10], // top, right, bottom, left
    filename: `${titulo}.pdf`,
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: {
      scale: 2,
      dpi: 192,
      logging: false,
      scrollX: 0,
      scrollY: 0,
      windowWidth: document.documentElement.offsetWidth
    },
    jsPDF: {
      unit: 'mm',
      format: 'a4',
      orientation: 'portrait',
      putOnlyUsedFonts: true,
      floatPrecision: 16
    },
    pagebreak: { mode: ['css', 'legacy'], before: '.page-break' }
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
        pdf.setFontSize(9);
        pdf.setTextColor(100);

        // Rodapé texto
        const footerText = `${empresaInfo.endereco} - CNPJ: ${empresaInfo.cnpj}`;
        pdf.text(footerText, pdf.internal.pageSize.getWidth() / 2, pageHeight - 10, { align: 'center' });

        // Numeração
        pdf.text(`Página ${i} de ${totalPages}`, pdf.internal.pageSize.getWidth() - 20, pageHeight - 10);
      }
    })
    .save();
});
</script>



<?php include 'footer.php'; ?>
