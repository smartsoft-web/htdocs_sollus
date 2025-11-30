<?php
include '../conexao.php';
session_start();

// Verifica empresa
$stmt = $conn->query("SELECT * FROM empresa LIMIT 1");
$empresa = $stmt->fetch_assoc();

// Verifica se o usuário está logado
$usuario_id = $_SESSION['usuario_id'] ?? null;

// Consulta se há dados bancários
$tem_dados_bancarios = false;
if ($usuario_id) {
    $stmt_banco = $conn->prepare("SELECT id FROM dados_bancarios WHERE usuario_id = ? LIMIT 1");
    $stmt_banco->bind_param("i", $usuario_id);
    $stmt_banco->execute();
    $stmt_banco->store_result();
    $tem_dados_bancarios = $stmt_banco->num_rows > 0;
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sistema Sefaz - Gerador de Nota Fiscal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function atualizarHora() {
      const agora = new Date();
      const data = agora.toLocaleDateString();
      const hora = agora.toLocaleTimeString();
      document.getElementById('dataHora').textContent = `${data} ${hora}`;
    }
    setInterval(atualizarHora, 1000);
    window.onload = atualizarHora;
  </script>
  <style>
    body {
      font-family: 'Courier New', monospace;
    }
  </style>
</head>
<body class="bg-gray-200 min-h-screen flex flex-col items-center justify-start p-4">

  <div class="w-full max-w-3xl bg-gray-100 border-2 border-gray-600 p-6 shadow-inner">

    <!-- Cabeçalho -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b-2 border-gray-600 pb-3 mb-4 gap-2">
      <div>
        <h1 class="text-lg sm:text-xl font-bold text-black uppercase tracking-wide">🖥 Sistema Sefaz</h1>
        <p class="text-xs sm:text-sm text-gray-800">Gerador de Nota Fiscal Eletrônica</p>
      </div>
      <div class="text-xs sm:text-sm text-gray-700 text-left sm:text-right">
        <p id="dataHora">Carregando...</p>
      </div>
    </div>

    <!-- Formulário -->
    <form action="nota.php" method="POST" class="space-y-4">

      <div>
        <label class="block text-xs sm:text-sm font-bold text-gray-800 uppercase">Cliente:</label>
        <input type="text" name="cliente" required
          class="mt-1 block w-full bg-white border border-gray-600 p-2 text-black font-mono text-sm focus:outline-none">
      </div>

      <div>
        <label class="block text-xs sm:text-sm font-bold text-gray-800 uppercase">Documento (CPF/CNPJ):</label>
        <input type="text" name="documento" required
          class="mt-1 block w-full bg-white border border-gray-600 p-2 text-black font-mono text-sm focus:outline-none">
      </div>

      <div>
        <label class="block text-xs sm:text-sm font-bold text-gray-800 uppercase">Produto ou Serviço:</label>
        <input type="text" name="produto" required
          class="mt-1 block w-full bg-white border border-gray-600 p-2 text-black font-mono text-sm focus:outline-none">
      </div>

      <div>
        <label class="block text-xs sm:text-sm font-bold text-gray-800 uppercase">Valor (R$):</label>
        <input type="text" name="valor" id="valor" required placeholder="0,00"
          class="mt-1 block w-full bg-white border border-gray-600 p-2 text-black font-mono text-sm focus:outline-none">
      </div>

      <div>
        <label class="block text-xs sm:text-sm font-bold text-gray-800 uppercase">Método de Pagamento:</label>
        <select name="metodo_pagamento" required
          class="mt-1 block w-full bg-white border border-gray-600 p-2 text-black font-mono text-sm focus:outline-none">
          <option value="">Selecione...</option>
          <option value="Dinheiro">Dinheiro</option>
          <option value="Pix">Pix</option>
          <option value="Cartão de Débito">Cartão de Débito</option>
          <option value="Cartão de Crédito">Cartão de Crédito</option>
          <option value="Boleto">Boleto</option>
          <option value="Transferência">Transferência</option>
        </select>
      </div>

      <!-- Botões -->
      <div class="flex flex-col sm:flex-row justify-between pt-4 gap-4">
<?php if ($tem_dados_bancarios): ?>
  <button type="submit"
    class="bg-gray-300 border border-gray-800 text-black px-5 py-2 font-bold hover:bg-gray-400 focus:outline-none">
    Gerar Nota Fiscal
  </button>
<?php else: ?>
  <p class="text-red-600 font-semibold text-sm">
    ⚠️ Cadastre os dados bancários antes de emitir uma nota fiscal.
  </p>
<?php endif; ?>

        <a href="../painel.php" class="text-blue-800 hover:underline text-sm text-center sm:text-left">
          Voltar
        </a>
      </div>
    </form>

    <!-- Informações da empresa -->
    <div class="mt-10 border-t-2 border-gray-600 pt-4 text-sm text-gray-800">
      <h2 class="font-bold mb-2 text-gray-900 uppercase">Dados da empresa</h2>
      <p><strong>Empresa:</strong> <?= $empresa['nome_empresa'] ?></p>
      <p><strong>Razão Social:</strong> <?= $empresa['razao_social'] ?: 'Não Informado' ?></p>
      <p><strong>Administrador:</strong> <?= $empresa['nome_administrador'] ?></p>
      <p><strong>CNPJ:</strong> <?= $empresa['cnpj'] ?: 'Não Informado' ?></p>
      <p><strong>Telefone:</strong> <?= $empresa['telefone'] ?: 'Não Informado' ?></p>
      <p><strong>Endereço:</strong> <?= $empresa['endereco'] ?: 'Não Informado' ?></p>
    </div>

  </div>

  <!-- Máscara de moeda -->
  <script>
    document.getElementById('valor').addEventListener('input', function (e) {
      let v = e.target.value.replace(/\D/g, '');
      v = (v / 100).toFixed(2) + '';
      v = v.replace(".", ",");
      v = v.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
      e.target.value = v;
    });
  </script>

</body>
</html>
