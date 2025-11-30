<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

$sql = "SELECT lp.id, lp.data_cadastro,
               u.razao_social AS nome_fornecedor,
               l.id AS licitacao_id,
               l.titulo AS titulo_licitacao,
               lf.id AS fornecedor_aprovado_id -- para saber se aprovado
        FROM licitacoes_precadastro lp
        INNER JOIN usuarios u ON lp.fornecedor_id = u.id
        INNER JOIN licitacoes l ON lp.licitacao_id = l.id
        LEFT JOIN licitacao_fornecedor lf ON lf.licitacao_id = lp.licitacao_id AND lf.fornecedor_id = lp.fornecedor_id
        ORDER BY l.titulo ASC, lp.data_cadastro DESC";

$result = $conn->query($sql);
$dados = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $dados[$row['licitacao_id']]['titulo'] = $row['titulo_licitacao'];
        $dados[$row['licitacao_id']]['precadastros'][] = $row;
    }
    $result->free();
}

include 'header.php';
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


<h1 class="text-3xl font-bold mt-10 mb-6 text-blue-700">Pré-Cadastros por Licitação</h1>


<?php if (empty($dados)): ?>
    <p class="text-gray-700 dark:text-gray-300">Nenhum pré-cadastro encontrado.</p>
<?php else: ?>
    <?php foreach ($dados as $licitacao_id => $info): ?>
        <section class="mb-10 bg-white dark:bg-gray-800 p-6 rounded shadow">
            <h2 class="text-2xl font-semibold mb-4 text-gray-900 dark:text-gray-100"><?= htmlspecialchars($info['titulo']) ?></h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse border border-gray-300 dark:border-gray-600">
                    <thead>
                        <tr class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left whitespace-nowrap">Fornecedor (Razão Social)</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left whitespace-nowrap">Data de Cadastro</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left whitespace-nowrap">Status</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($info['precadastros'] as $p): ?>
                            <tr class="hover:bg-gray-100 dark:hover:bg-gray-700 align-top">
                                <td class="border border-gray-300 dark:border-gray-600 px-4 py-2 whitespace-nowrap"><?= htmlspecialchars($p['nome_fornecedor']) ?></td>
                                <td class="border border-gray-300 dark:border-gray-600 px-4 py-2 whitespace-nowrap"><?= htmlspecialchars($p['data_cadastro']) ?></td>
                                <td class="border border-gray-300 dark:border-gray-600 px-4 py-2 whitespace-nowrap capitalize">
                                    <?= $p['fornecedor_aprovado_id'] ? 'Aprovado' : 'Pendente' ?>
                                </td>
 
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'footer.php'; ?>
