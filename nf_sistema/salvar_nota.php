<?php
require_once '../conexao.php';

// RECEBER
$nome = $_POST['nome_cliente'];
$cpf = $_POST['cpf_cliente'];
$produto = $_POST['produto'];
$valor = number_format($_POST['valor'], 2, '.', '');
$forma_pagamento = $_POST['forma_pagamento'];
$parcelas = ($forma_pagamento === "Crédito") ? intval($_POST['parcelas']) : 0;

// INFORMAÇÕES
$data = date('Y-m-d H:i:s');
$id_unico = uniqid();
$nome_arquivo = "NF_$id_unico.pdf";
$nome_qrcode = "QR_$id_unico.png";

// GERA QR CODE (base64 simples)
include 'phpqrcode/qrlib.php';
$textoQR = "Nota Fiscal\nCliente: $nome\nCPF: $cpf\nProduto: $produto\nValor: R$ $valor\nData: $data";
$dir = "qrcode/";
if (!file_exists($dir)) mkdir($dir);
QRcode::png($textoQR, $dir.$nome_qrcode);

// GERA PDF
require 'fpdf/fpdf.php';
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'NOTA FISCAL - COMPROVANTE',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Ln(5);

$pdf->Cell(190,8,"Cliente: $nome",0,1);
$pdf->Cell(190,8,"CPF: $cpf",0,1);
$pdf->Cell(190,8,"Produto/Serviço: $produto",0,1);
$pdf->Cell(190,8,"Valor Total: R$ $valor",0,1);
$pdf->Cell(190,8,"Forma de Pagamento: $forma_pagamento",0,1);
if ($forma_pagamento === "Crédito") {
    $parcela_valor = number_format($valor / $parcelas, 2, ',', '');
    $pdf->Cell(190,8,"Parcelas: $parcelas x R$ $parcela_valor",0,1);
}
$pdf->Cell(190,8,"Data de Emissão: $data",0,1);
$pdf->Ln(10);
$pdf->Cell(190,8,"Autenticidade via QR Code:",0,1);
$pdf->Image("qrcode/$nome_qrcode", 10, $pdf->GetY(), 50);

if (!file_exists("pdfs/")) mkdir("pdfs/");
$caminho_pdf = "pdfs/" . $nome_arquivo;
$pdf->Output("F", $caminho_pdf);

// SALVAR NO BANCO
$stmt = $conn->prepare("INSERT INTO notas (nome_cliente, cpf_cliente, produto, valor, forma_pagamento, parcelas, caminho_pdf, caminho_qrcode) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $nome, $cpf, $produto, $valor, $forma_pagamento, $parcelas, $caminho_pdf, $dir.$nome_qrcode);
$stmt->execute();

echo "<p>Nota emitida com sucesso! <a href='$caminho_pdf' target='_blank'>Visualizar PDF</a></p>";
echo "<p><a href='consultar_notas.php'>Ver todas as notas</a></p>";
?>
