<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerar Nota Fiscal</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h2>Gerar Nota Fiscal</h2>
  <form action="salvar_nota.php" method="POST">
    <input type="text" name="nome_cliente" placeholder="Nome do Cliente" required><br>
    <input type="text" name="cpf_cliente" placeholder="CPF" required><br>
    <input type="text" name="produto" placeholder="Produto / Serviço" required><br>
    <input type="number" name="valor" step="0.01" placeholder="Valor (R$)" required><br>

    <label>Forma de Pagamento:</label><br>
    <select name="forma_pagamento" id="forma_pagamento" onchange="toggleParcelas()" required>
      <option value="Pix">Pix</option>
      <option value="Boleto">Boleto</option>
      <option value="Débito">Débito</option>
      <option value="Crédito">Crédito</option>
    </select><br>

    <div id="parcelas_div" style="display:none;">
      <label>Parcelas:</label>
      <select name="parcelas">
        <option value="1">1x</option>
        <option value="2">2x</option>
        <option value="3">3x</option>
        <option value="4">4x</option>
        <option value="5">5x</option>
        <option value="6">6x</option>
      </select><br>
    </div>

    <button type="submit">Emitir Nota</button>
  </form>

  <script>
    function toggleParcelas() {
      const forma = document.getElementById("forma_pagamento").value;
      document.getElementById("parcelas_div").style.display = (forma === "Crédito") ? "block" : "none";
    }
  </script>
</body>
</html>
