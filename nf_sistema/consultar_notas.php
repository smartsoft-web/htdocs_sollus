<?php
require_once '../conexao.php';
$notas = $conn->query("SELECT * FROM notas ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Notas Emitidas</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h2>Notas Emitidas</h2>
  <table>
    <thead>
      <tr>
        <th>#</th><th>Cliente</th><th>Valor</th><th>Pagamento</th><th>Data</th><th>PDF</th><th>QR Code</th>
      </tr>
    </thead>
    <tbody>
      <?php while($n = $notas->fetch_assoc()): ?>
        <tr>
          <td><?= $n['id'] ?></td>
          <td><?= htmlspecialchars($n['nome_cliente']) ?></td>
          <td>R$ <?= number_format($n['valor'], 2, ',', '.') ?></td>
          <td><?= $n['forma_pagamento'] ?><?= $n['parcelas'] ? " ({$n['parcelas']}x)" : "" ?></td>
          <td><?= date('d/m/Y H:i', strtotime($n['data_emissao'])) ?></td>
          <td><a href="<?= $n['caminho_pdf'] ?>" target="_blank">PDF</a></td>
          <td><img src="<?= $n['caminho_qrcode'] ?>" width="50"></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
