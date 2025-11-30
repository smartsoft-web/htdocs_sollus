<?php
include '../conexao.php';
$id = $_GET['id'] ?? null;

if (!$id) {
  die('Nota não especificada.');
}

$stmt = $conn->prepare("SELECT * FROM notas_fiscais WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$nota = $result->fetch_assoc();

if (!$nota) {
  die('Nota não encontrada.');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Nota Fiscal #<?= $nota['numero_nf'] ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 text-gray-800">
  <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

    <h1 class="text-xl font-bold mb-4">Nota Fiscal Eletrônica</h1>

    <p><strong>Número:</strong> <?= $nota['numero_nf'] ?></p>
    <p><strong>Cliente:</strong> <?= htmlspecialchars($nota['cliente']) ?></p>
    <p><strong>Documento:</strong> <?= htmlspecialchars($nota['documento']) ?></p>
    <p><strong>Produto:</strong> <?= htmlspecialchars($nota['produto']) ?></p>
    <p><strong>Valor:</strong> R$ <?= number_format($nota['valor'], 2, ',', '.') ?></p>
    <p><strong>Desconto:</strong> R$ <?= number_format($nota['desconto'], 2, ',', '.') ?></p>
    <p><strong>Total:</strong> R$ <?= number_format($nota['total'], 2, ',', '.') ?></p>
    <p><strong>Pagamento:</strong> <?= $nota['metodo_pagamento'] ?></p>
    <p><strong>Código de Segurança:</strong> <?= $nota['codigo_seguranca'] ?></p>
    <p><strong>Chave de Acesso SEFAZ:</strong> <?= $nota['chave_acesso'] ?></p>
    <p><strong>Data de Emissão:</strong> <?= date('d/m/Y H:i', strtotime($nota['data_emissao'])) ?></p>

    <div class="mt-4">
      <img src="<?= $nota['caminho_qrcode'] ?>" alt="QR Code" class="w-32 h-32 border p-1">
    </div>

    <div class="mt-4 text-xs text-gray-600">
      <strong>Assinatura Digital:</strong>
      <p style="word-break: break-all;"><?= $nota['assinatura'] ?></p>
    </div>

    <div class="mt-6">
      <a href="index.php" class="text-blue-600 hover:underline">← Voltar</a>
    </div>
  </div>
</body>
</html>
