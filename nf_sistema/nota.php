<?php
require_once 'phpqrcode/qrlib.php';
include '../conexao.php';
date_default_timezone_set('America/Sao_Paulo');

// --- Dados do formulário ---
$cliente         = htmlspecialchars($_POST['cliente'] ?? '');
$documento       = htmlspecialchars($_POST['documento'] ?? '');
$produto         = htmlspecialchars($_POST['produto'] ?? '');
$valorFormatado  = $_POST['valor'] ?? '0,00';
$metodoPagamento = $_POST['metodo_pagamento'] ?? 'Não informado';
$desconto        = floatval($_POST['desconto'] ?? 0.00);

// Convertendo valor para float (considerando vírgula e ponto)
$valorFloat     = (float) str_replace(['.', ','], ['', '.'], $valorFormatado);
$totalFloat     = $valorFloat - $desconto;
$totalFormatado = number_format($totalFloat, 2, ',', '.');
$valorFormatado = number_format($valorFloat, 2, ',', '.');
$descontoFormatado = number_format($desconto, 2, ',', '.');

// --- Cálculo dos tributos ---
$baseCalculo = $totalFloat;

$aliquotaICMS  = 0.18;
$aliquotaPIS   = 0.0065;
$aliquotaCOFINS= 0.03;
$aliquotaISS   = 0.02;
$aliquotaIPI   = 0.04;

$icms   = $baseCalculo * $aliquotaICMS;
$pis    = $baseCalculo * $aliquotaPIS;
$cofins = $baseCalculo * $aliquotaCOFINS;
$iss    = $baseCalculo * $aliquotaISS;
$ipi    = $baseCalculo * $aliquotaIPI;

$icmsFormatado   = number_format($icms, 2, ',', '.');
$pisFormatado    = number_format($pis, 2, ',', '.');
$cofinsFormatado = number_format($cofins, 2, ',', '.');
$issFormatado    = number_format($iss, 2, ',', '.');
$ipiFormatado    = number_format($ipi, 2, ',', '.');

// Código de segurança e número da nota
$codigoSeguranca = strtoupper(bin2hex(random_bytes(8)));
$numeroNF         = rand(100000, 999999);
$dataAtual        = date('d/m/Y H:i');

// --- Dados da empresa ---
$query   = "SELECT * FROM empresa LIMIT 1";
$result  = $conn->query($query);
$empresa = $result->fetch_assoc();

if (!$empresa) {
    die('Erro: Dados da empresa não encontrados no banco de dados.');
}

// Função para gerar chave de acesso SEFAZ
function gerarChaveAcessoReal($cnpj, $numeroNF) {
    $cUF    = '35';
    $data   = date('ym');
    $mod    = '55';
    $serie  = '001';
    $tpEmis = '1';
    $cNF    = str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT);

    $cnpjNumeros = preg_replace('/\D/', '', $cnpj);
    if (strlen($cnpjNumeros) != 14) {
        die("Erro: CNPJ inválido para gerar chave de acesso.");
    }

    $base = $cUF . $data . $cnpjNumeros . $mod . $serie . str_pad($numeroNF, 9, '0', STR_PAD_LEFT) . $tpEmis . $cNF;

    if (strlen($base) != 43) {
        die("Erro: Base da chave de acesso com tamanho inválido: " . strlen($base));
    }

    $peso = [4,3,2,9,8,7,6,5,4,3,2,9,8,7,6,5,4,3,2,9,8,7,6,5,4,3,2,9,8,7,6,5,4,3,2,9,8,7,6,5,4,3,2];
    $soma = 0;
    for ($i = 0; $i < 43; $i++) {
        $soma += intval($base[$i]) * $peso[$i];
    }
    $resto = $soma % 11;
    $dv = ($resto == 0 || $resto == 1) ? 0 : (11 - $resto);

    return $base . $dv;
}

$chaveAcessoSEFAZ = gerarChaveAcessoReal($empresa['cnpj'], $numeroNF);

// Texto para QR Code e assinatura
$notaString = "Nota Fiscal Eletrônica\nNº: $numeroNF\nCliente: $cliente\nDocumento: $documento\nProduto: $produto\nValor: R$ $valorFormatado\nDesconto: R$ $descontoFormatado\nTotal: R$ $totalFormatado\nPagamento: $metodoPagamento\nData: $dataAtual\nCódigo de Segurança: $codigoSeguranca\nChave de Acesso SEFAZ: $chaveAcessoSEFAZ";

// --- Gerar QR Code ---
if (!is_dir('qrcode')) mkdir('qrcode', 0755, true);
$nomeArquivoQR = "qrcode/qrcode_$numeroNF.png";
QRcode::png($notaString, $nomeArquivoQR, QR_ECLEVEL_Q, 6);

// --- Carregar chave privada e certificado ---

$privateKeyPath = __DIR__ . '/chave_privada.pem'; // ajuste o caminho se necessário
$certPath       = __DIR__ . '/certificado.pem';

// Leitura da chave privada
$privateKeyContent = @file_get_contents($privateKeyPath);
if ($privateKeyContent === false) {
    die('Erro: Não foi possível ler o arquivo da chave privada.');
}

// Tente carregar chave privada (caso tenha senha, informe no 2º parâmetro)
$privateKey = @openssl_pkey_get_private($privateKeyContent);
if ($privateKey === false) {
    die('Erro: Não foi possível carregar a chave privada. Verifique o formato do arquivo.');
}

// Leitura do certificado público
$certContent = @file_get_contents($certPath);
if ($certContent === false) {
    die('Erro: Não foi possível ler o arquivo do certificado.');
}

$publicCert = @openssl_x509_read($certContent);
if ($publicCert === false) {
    die('Erro: Não foi possível carregar o certificado.');
}

// Assinar o conteúdo da nota
openssl_sign($notaString, $assinaturaBinaria, $privateKey, OPENSSL_ALGO_SHA256);
$assinaturaBase64 = base64_encode($assinaturaBinaria);

// Liberar a chave privada
openssl_free_key($privateKey);
?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Nota Fiscal Eletrônica <?= $numeroNF ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 text-sm leading-relaxed p-6">
  <div class="max-w-3xl mx-auto bg-white border p-8 rounded-lg shadow">

    <div class="flex justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold">Nota Fiscal Eletrônica</h1>
        <p><?= htmlspecialchars($empresa['nome_empresa'] ?? 'Empresa Exemplo') ?></p>
        <p><?= htmlspecialchars($empresa['razao_social']) ?></p>
        <p><?= htmlspecialchars($empresa['endereco']) ?></p>
      </div>
      <div class="text-right">
        <p><strong>CNPJ:</strong> <?= htmlspecialchars($empresa['cnpj']) ?></p>
        <p><strong>Tel:</strong> <?= htmlspecialchars($empresa['telefone']) ?></p>
        <p><strong>Responsável:</strong> <?= htmlspecialchars($empresa['nome_administrador']) ?></p>
      </div>
    </div>

    <hr class="my-4">

    <div class="grid grid-cols-2 mb-6">
      <div>
        <p><strong>Nº da Nota:</strong> <?= $numeroNF ?></p>
        <p><strong>Data de Emissão:</strong> <?= $dataAtual ?></p>
        <p><strong>Forma de Pagamento:</strong> <?= $metodoPagamento ?></p>
      </div>
      <div class="text-right">
        <p><strong>Código de Segurança:</strong><br><?= $codigoSeguranca ?></p>
      </div>
    </div>

    <div class="bg-gray-100 p-4 rounded mb-6">
      <h2 class="font-bold mb-2">Destinatário</h2>
      <p><strong>Nome:</strong> <?= htmlspecialchars($cliente) ?></p>
      <p><strong>CPF/CNPJ:</strong> <?= htmlspecialchars($documento) ?></p>
    </div>

    <!-- Produtos e valores -->
    <div class="w-full max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-4 mb-8">
      <table class="w-full text-sm text-gray-700">
        <thead class="bg-gray-100 border-b border-gray-300">
          <tr>
            <th class="p-3 text-left font-semibold uppercase tracking-wide">Produto</th>
            <th class="p-3 text-right font-semibold uppercase tracking-wide">Valor</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
            <td class="p-3"><?= htmlspecialchars($produto) ?></td>
            <td class="p-3 text-right">R$ <?= $valorFormatado ?></td>
          </tr>
          <tr class="border-b border-gray-200 hover:bg-gray-50 text-gray-500 transition-colors">
            <td class="p-3">Desconto</td>
            <td class="p-3 text-right">R$ <?= $descontoFormatado ?></td>
          </tr>
          <tr class="bg-gray-100 font-semibold text-green-700">
            <td class="p-3">Total</td>
            <td class="p-3 text-right">R$ <?= $totalFormatado ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Tributos -->
    <div class="w-full max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-4">
      <table class="w-full text-sm text-gray-700">
        <thead class="bg-gray-100 border-b border-gray-300">
          <tr>
            <th class="p-3 text-left font-semibold uppercase tracking-wide">Tributos Incidentes (Lei 12.741/2012)</th>
            <th class="p-3 text-right font-semibold uppercase tracking-wide">Valor (R$)</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-xs">
            <td class="px-2 py-1">ICMS (18%)</td>
            <td class="px-2 py-1 text-right"><?= $icmsFormatado ?></td>
          </tr>
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-xs">
            <td class="px-2 py-1">PIS (0,65%)</td>
            <td class="px-2 py-1 text-right"><?= $pisFormatado ?></td>
          </tr>
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-xs">
            <td class="px-2 py-1">COFINS (3%)</td>
            <td class="px-2 py-1 text-right"><?= $cofinsFormatado ?></td>
          </tr>
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-xs">
            <td class="px-2 py-1">ISS (2%)</td>
            <td class="px-2 py-1 text-right"><?= $issFormatado ?></td>
          </tr>
          <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-xs">
            <td class="px-2 py-1">IPI (4%)</td>
            <td class="px-2 py-1 text-right"><?= $ipiFormatado ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="flex items-center justify-between mt-6">
      <div>
        <p class="text-xs text-gray-600"><strong>Chave de Acesso SEFAZ:</strong><br><?= $chaveAcessoSEFAZ ?></p>
      </div>
      <img src="<?= $nomeArquivoQR ?>" alt="QR Code" class="w-28 h-28 border p-1" />
    </div>

    <div class="mt-8 text-xs text-gray-600 break-all">
      <p><strong>Assinatura Digital (Base64):</strong><br><?= $assinaturaBase64 ?></p>
    </div>

    <hr class="my-6" />

    <div class="text-xs text-gray-600 leading-relaxed">
      <p>
        Este documento foi emitido com base na legislação vigente, de acordo com o <strong>Ajuste SINIEF 07/05</strong>, e possui validade jurídica garantida por meio de <strong>assinatura digital certificada</strong>, conforme o padrão ICP-Brasil.<br />
        As informações aqui declaradas são de responsabilidade do emissor, em conformidade com a Lei Federal nº 12.682/2012 e a LGPD (Lei nº 13.709/2018).<br />
        Para consulta da autenticidade e validade, utilize a chave de acesso acima no portal da Secretaria da Fazenda.
      </p>
    </div>

    <div class="text-center mt-10 no-print">
      <button onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">Imprimir / Salvar PDF</button>
      <a href="index.php" class="ml-4 text-blue-600 hover:underline">Voltar</a>
    </div>

  </div>
  <form action="gerar_pdf.php" method="post">
  <!-- Inclua inputs hidden com os dados da nota, se quiser -->
  <input type="hidden" name="cliente" value="<?= htmlspecialchars($cliente) ?>" />
  <input type="hidden" name="produto" value="<?= htmlspecialchars($produto) ?>" />
  <input type="hidden" name="valor" value="<?= htmlspecialchars($valorFormatado) ?>" />
  <!-- mais campos conforme necessário -->
  <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 mt-4">Baixar PDF da Nota</button>
</form>

</body>
</html>