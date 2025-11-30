<?php
// Ajuste o timezone
date_default_timezone_set('America/Sao_Paulo');

// Exemplo da string a ser assinada (você pode montar como no seu código)
$textoNota = "Nota Fiscal Eletrônica Exemplo\nNúmero: 123456\nCliente: João Silva\nValor: R$ 100,00";

// Caminho para sua chave privada (ajuste para o caminho correto)
$privateKeyPath = __DIR__ . '/chave_privada.pem';

// Lê o conteúdo da chave privada
$privateKeyContent = file_get_contents($privateKeyPath);
if (!$privateKeyContent) {
    die('Erro: Não foi possível ler o arquivo da chave privada.');
}

// Carrega a chave privada
$privateKey = openssl_pkey_get_private($privateKeyContent);
if (!$privateKey) {
    die('Erro: Não foi possível carregar a chave privada.');
}

// Assina o texto usando SHA256
openssl_sign($textoNota, $assinaturaBinaria, $privateKey, OPENSSL_ALGO_SHA256);

// Codifica a assinatura em Base64 para facilitar exibição/transmissão
$assinaturaBase64 = base64_encode($assinaturaBinaria);

// Exibe o resultado
echo "<h2>Texto a ser assinado:</h2><pre>" . htmlspecialchars($textoNota) . "</pre>";
echo "<h2>Assinatura digital (Base64):</h2><textarea rows='10' cols='80'>" . $assinaturaBase64 . "</textarea>";

// Libera a chave da memória
openssl_free_key($privateKey);
?>
