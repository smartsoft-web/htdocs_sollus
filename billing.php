<?php include 'header.php'; ?>
<?php include 'conexao.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    echo "<p class='text-red-600 text-center mt-4'>Usuário não autenticado.</p>";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT nome_titular, numero_cartao, validade_mes, validade_ano, banco, agencia, conta, tipo_conta 
                        FROM dados_bancarios 
                        WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Conta de Faturamento</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .cartao {
      width: 320px;
      height: 200px;
      border-radius: 12px;
      background: linear-gradient(135deg, #4b6cb7, #182848);
      color: white;
      padding: 20px;
      font-family: 'Courier New', Courier, monospace;
      transition: all 0.3s ease-in-out;
    }
  </style>
</head>
<body class="bg-gray-100">
    <section class="max-w-6xl mx-auto mt-16 p-6 bg-white rounded shadow-md">
  <h2 class="text-xl font-semibold mb-6 text-gray-800">Contas Cadastradas</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-sm">
          <h3 class="text-gray-800 font-semibold text-sm mb-1"><?= htmlspecialchars($row['nome_titular']) ?></h3>
          <p class="text-xs text-gray-600 mb-2"><?= htmlspecialchars($row['banco']) ?> - <?= htmlspecialchars($row['tipo_conta']) ?></p>
          <p class="text-sm"><strong>Agência:</strong> <?= htmlspecialchars($row['agencia']) ?></p>
          <p class="text-sm"><strong>Conta:</strong> <?= htmlspecialchars($row['conta']) ?></p>
          <p class="text-sm"><strong>Cartão:</strong> <?= substr($row['numero_cartao'], 0, 4) ?> •••• •••• <?= substr($row['numero_cartao'], -4) ?></p>
          <p class="text-sm"><strong>Validade:</strong> <?= $row['validade_mes'] ?>/<?= $row['validade_ano'] ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-gray-500">Nenhuma conta cadastrada até o momento.</p>
  <?php endif; ?>
</section>

<!-- Overlay e Modal -->
<div id="overlayModal" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 hidden">
  <div class="bg-white rounded-lg max-w-xl p-8 text-gray-800 shadow-lg text-sm">
    <h2 class="text-lg font-semibold mb-4 text-blue-700">📌 Por que precisamos dos seus dados bancários?</h2>
    <p class="mb-3">
      Para emissão de nota fiscal de serviços, é necessário vincular a movimentação financeira aos dados do responsável. Isso garante:
    </p>
    <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
      <li>Conformidade fiscal e contábil;</li>
      <li>Geração automática de notas com os dados do titular correto;</li>
      <li>Evita rejeições no sistema de faturamento eletrônico (NFSe);</li>
      <li>Permite o reembolso ou repasse bancário corretamente.</li>
    </ul>
    <p class="mb-6">
      Seus dados são protegidos e utilizados apenas para fins de faturamento e emissão legal da nota fiscal, conforme exigido por lei.
    </p>
    <div class="text-right">
      <button onclick="fecharModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Entendi</button>
    </div>
  </div>
</div>

<script>
// Exibir o modal apenas na primeira vez
document.addEventListener("DOMContentLoaded", function () {
  if (!localStorage.getItem("modalVistoBilling")) {
    document.getElementById("overlayModal").classList.remove("hidden");
  }
});

function fecharModal() {
  document.getElementById("overlayModal").classList.add("hidden");
  localStorage.setItem("modalVistoBilling", "sim");
}
</script>

  <!-- Cartão Animado -->
   <div class="max-w-4xl mx-auto p-6 mt-20 bg-white shadow-md rounded-md grid md:grid-cols-2 gap-6">
  <div class="flex items-center justify-center">
    <div class="cartao shadow-lg">
      <h3 class="text-lg">Cartão de Crédito</h3>
      <div class="mt-8 text-xl tracking-widest" id="cartao_numero">•••• •••• •••• ••••</div>
      <div class="flex justify-between mt-6 text-sm">
        <div id="cartao_titular">NOME TITULAR</div>
        <div id="cartao_validade">MM/AAAA</div>
      </div>
    </div>
  </div>
</div>
</div>
<div class="max-w-4xl mx-auto p-6 mt-20 bg-white shadow-md rounded-md grid md:grid-cols-2 gap-6">

  <div>
    <h2 class="text-xl font-semibold mb-4">Conta de Faturamento</h2>
    <form action="salvar_billing.php" method="POST">
      <div class="mb-3">
        <label class="block">Nome do Titular</label>
        <input type="text" name="nome_titular" oninput="atualizarCartao()" id="titular" class="w-full border p-2 rounded" required>
      </div>
      <div class="mb-3">
        <label class="block">Número do Cartão</label>
        <input type="text" name="numero_cartao" oninput="atualizarCartao()" id="numero" maxlength="19" class="w-full border p-2 rounded" required>
      </div>
      <div class="mb-3 grid grid-cols-2 gap-2">
        <div>
          <label>Val. Mês</label>
          <input type="text" name="validade_mes" oninput="atualizarCartao()" id="mes" maxlength="2" class="w-full border p-2 rounded" required>
        </div>
        <div>
          <label>Val. Ano</label>
          <input type="text" name="validade_ano" oninput="atualizarCartao()" id="ano" maxlength="4" class="w-full border p-2 rounded" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="block">CVV</label>
        <input type="text" name="cvv" maxlength="4" class="w-full border p-2 rounded" required>
      </div>
      <div class="mb-3">
        <label>CPF do Titular</label>
        <input type="text" name="cpf_titular" class="w-full border p-2 rounded">
      </div>
      <h2 class="text-xl font-semibold mb-4">Dados Bancário</h2>
      <div class="mb-3">
        <label>Banco</label>
        <input type="text" name="banco" class="w-full border p-2 rounded">
      </div>
      <div class="mb-3 grid grid-cols-2 gap-2">
        <div>
          <label>Agência</label>
          <input type="text" name="agencia" class="w-full border p-2 rounded">
        </div>
        <div>
          <label>Conta</label>
          <input type="text" name="conta" class="w-full border p-2 rounded">
        </div>
      </div>
      <div class="mb-3">
        <label>Tipo de Conta</label>
        <select name="tipo_conta" class="w-full border p-2 rounded">
          <option value="Corrente">Corrente</option>
          <option value="Poupança">Poupança</option>
        </select>
      </div>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Salvar</button>
    </form>
  </div>



<script>
function atualizarCartao() {
  document.getElementById('cartao_titular').innerText = document.getElementById('titular').value || "NOME TITULAR";
  const numero = document.getElementById('numero').value.replace(/\D/g, '').padEnd(16, '•');
  const formatado = numero.match(/.{1,4}/g)?.join(" ") || '•••• •••• •••• ••••';
  document.getElementById('cartao_numero').innerText = formatado;
  const mes = document.getElementById('mes').value || "MM";
  const ano = document.getElementById('ano').value || "AAAA";
  document.getElementById('cartao_validade').innerText = `${mes}/${ano}`;
}
</script>

</body>
</html>
