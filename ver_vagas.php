<?php
session_start();
include 'conexao.php';
$title = "Vagas Disponíveis";
include 'header.php';

// BUSCAR todas as vagas (sem filtro de prazo para garantir que mostre)
$sql = "SELECT * FROM vagas ORDER BY data_criacao DESC";
$result = $conn->query($sql);

if (!$result) {
    echo "<div class='max-w-5xl mx-auto px-4'><p class='text-red-600'>Erro ao consultar vagas: " . $conn->error . "</p></div>";
    include 'footer.php';
    exit;
}

$mensagem = '';

// PROCESSAR candidatura
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['candidatar'])) {
    $vaga_id = intval($_POST['vaga_id']);
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);

    if (empty($nome) || empty($email) || empty($_FILES['curriculo']['name'])) {
        $mensagem = "Preencha todos os campos e anexe seu currículo.";
    } else {
        $uploadsDir = "uploads/curriculos/vaga_$vaga_id/";
        if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0777, true);

        $curriculo_tmp = $_FILES['curriculo']['tmp_name'];
        $curriculo_nome = basename($_FILES['curriculo']['name']);
        $curriculo_path = $uploadsDir . $curriculo_nome;

        if (move_uploaded_file($curriculo_tmp, $curriculo_path)) {
            $stmt = $conn->prepare("INSERT INTO candidatos (vaga_id, nome, email, curriculo, data_candidatura) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("isss", $vaga_id, $nome, $email, $curriculo_nome);

            if ($stmt->execute()) {
                $mensagem = "Candidatura enviada com sucesso!";
            } else {
                $mensagem = "Erro ao enviar candidatura: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $mensagem = "Erro ao fazer upload do currículo.";
        }
    }
}
?>

<div class="max-w-5xl mx-auto px-4 pt-32 pb-6">
    <h1 class="text-3xl font-bold mb-6">Vagas Disponíveis</h1>

    <?php if ($mensagem): ?>
        <div class="mb-4 p-3 rounded bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100 shadow">
            <?= htmlspecialchars($mensagem) ?>
        </div>
    <?php endif; ?>

    <?php if ($result->num_rows === 0): ?>
        <p class="text-gray-600 dark:text-gray-400">Nenhuma vaga cadastrada no momento.</p>
    <?php else: ?>
        <div class="space-y-6">
            <?php while ($vaga = $result->fetch_assoc()): ?>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <h2 class="text-xl font-semibold mb-2"><?= htmlspecialchars($vaga['titulo']) ?></h2>
                    <p class="mb-2 whitespace-pre-line"><?= htmlspecialchars($vaga['descricao']) ?></p>
                    <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                        Prazo para candidatura: <?= date('d/m/Y', strtotime($vaga['prazo'])) ?><br>
                        Criado em: <?= date('d/m/Y H:i', strtotime($vaga['data_criacao'])) ?>
                    </p>

                    <button
                        data-vaga-id="<?= $vaga['id'] ?>"
                        data-vaga-titulo="<?= htmlspecialchars($vaga['titulo'], ENT_QUOTES) ?>"
                        class="btn-candidatar bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded font-semibold transition"
                    >
                        Se Candidatar
                    </button>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Candidatura -->
<div id="modalCandidatura" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
  <div class="bg-white dark:bg-gray-800 rounded-lg max-w-lg w-full p-6 relative">
    <button id="fecharModal" class="absolute top-3 right-4 text-gray-700 dark:text-gray-300 hover:text-red-600 text-xl font-bold">&times;</button>
    <h3 id="modalTitulo" class="text-2xl font-bold mb-4">Candidatar-se à Vaga</h3>
    
    <form id="formCandidatura" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="vaga_id" id="vaga_id" value="">
        <input type="hidden" name="candidatar" value="1">
        
        <div>
            <label for="nome" class="block mb-1 font-semibold">Nome Completo</label>
            <input type="text" id="nome" name="nome" required class="w-full border border-gray-300 p-2 rounded dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label for="email" class="block mb-1 font-semibold">E-mail</label>
            <input type="email" id="email" name="email" required class="w-full border border-gray-300 p-2 rounded dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label for="curriculo" class="block mb-1 font-semibold">Anexar Currículo (PDF, DOC)</label>
            <input type="file" id="curriculo" name="curriculo" required accept=".pdf,.doc,.docx" class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-100 file:text-green-700 hover:file:bg-green-200">
        </div>
        <div class="flex justify-end">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded font-semibold shadow">Enviar Candidatura</button>
        </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalCandidatura');
    const btnFechar = document.getElementById('fecharModal');
    const form = document.getElementById('formCandidatura');
    const vagaIdInput = document.getElementById('vaga_id');
    const modalTitulo = document.getElementById('modalTitulo');

    document.querySelectorAll('.btn-candidatar').forEach(btn => {
        btn.addEventListener('click', () => {
            const vagaId = btn.getAttribute('data-vaga-id');
            const vagaTitulo = btn.getAttribute('data-vaga-titulo');
            vagaIdInput.value = vagaId;
            modalTitulo.textContent = `Candidatar-se à vaga: ${vagaTitulo}`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    btnFechar.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        form.reset();
    });

    modal.addEventListener('click', e => {
        if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            form.reset();
        }
    });
});
</script>

<?php include 'footer.php'; ?>
