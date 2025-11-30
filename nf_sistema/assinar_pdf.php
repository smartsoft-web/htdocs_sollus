<?php
if (!extension_loaded('pdf')) {
    die('Erro: extensão PDFLib não está instalada ou habilitada no PHP.');
}

if (empty($_GET['file'])) {
    die('Erro: arquivo PDF não informado.');
}

$fileOriginal = __DIR__ . '/' . basename($_GET['file']);
$fileAssinado = __DIR__ . '/nota_assinada.pdf';

// Certificado e chave privada - ajuste os caminhos corretos
$certFile = __DIR__ . '/certificado.pem';
$keyFile  = __DIR__ . '/chave_privada.pem';
$keyPassword = ''; // coloque a senha da chave privada se houver

if (!file_exists($fileOriginal) || !file_exists($certFile) || !file_exists($keyFile)) {
    die('Erro: arquivo original, certificado ou chave privada não encontrados.');
}

try {
    $p = new PDFlib();

    if ($p->begin_document($fileAssinado, "") == 0) {
        throw new Exception("Erro: " . $p->get_errmsg());
    }

    $doc = $p->open_pdi_document($fileOriginal, "");
    if ($doc == 0) {
        throw new Exception("Erro abrindo PDF original: " . $p->get_errmsg());
    }

    $pageCount = $p->pcos_get_number($doc, "length:pages");

    for ($i = 1; $i <= $pageCount; $i++) {
        $page = $p->open_pdi_page($doc, $i, "");
        if ($page == 0) {
            throw new Exception("Erro abrindo página $i: " . $p->get_errmsg());
        }

        $p->begin_page_ext(0, 0, "clonepage={$i}");
        $p->end_page_ext("");
        $p->close_pdi_page($page);
    }

    $p->close_pdi_document($doc);

    $sigOpts = "filter=adbe.pkcs7.detached certfile=$certFile keyfile=$keyFile keypassword=$keyPassword contact=contato@empresa.com location='Sao Paulo' reason='Assinatura digital da nota fiscal'";

    $p->sign_document("", $sigOpts);

    $p->end_document("");

    // Forçar download do PDF assinado
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="nota_assinada.pdf"');
    header('Content-Length: ' . filesize($fileAssinado));
    readfile($fileAssinado);

    // Opcional: apagar arquivo após download
    // unlink($fileAssinado);

} catch (Exception $e) {
    die("Erro durante assinatura do PDF: " . $e->getMessage());
}
