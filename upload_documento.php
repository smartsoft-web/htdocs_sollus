<?php
session_start();
include 'conexao.php';

// Verifica se usuário é admin
if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    die("Acesso negado.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método inválido.");
}

// Verifica campos obrigatórios
$licitacao_id = intval($_POST['licitacao_id'] ?? 0);
$titulo_documento = trim($_POST['titulo_documento'] ?? '');

if ($licitacao_id <= 0) {
    die("Licitação inválida.");
}

if ($titulo_documento === '') {
    die("O título do documento é obrigatório.");
}

if (!isset($_FILES['documento']) || $_FILES['documento']['error'] !== UPLOAD_ERR_OK) {
    die("Erro no upload do arquivo.");
}

// Extensões permitidas
$permitidos = ['pdf','doc','docx','xls','xlsx','jpg','jpeg','png','txt'];
$ext = strtolower(pathinfo($_FILES['documento']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $permitidos)) {
    die("Formato do arquivo não permitido.");
}

// Cria pastas se não existirem
if (!is_dir('uploads')) mkdir('uploads', 0755);
if (!is_dir('uploads/licitacoes')) mkdir('uploads/licitacoes', 0755);

// Gera nome único para arquivo
$novo_nome = uniqid('doc_') . '.' . $ext;
$destino = 'uploads/licitacoes/' . $novo_nome;

// Move arquivo enviado para destino
if (!move_uploaded_file($_FILES['documento']['tmp_name'], $destino)) {
    die("Falha ao salvar o arquivo no servidor.");
}

// Salva registro no banco
$stmt = $conn->prepare("INSERT INTO licitacao_documentos (licitacao_id, arquivo, nome_original, titulo, enviado_em) VALUES (?, ?, ?, ?, NOW())");
$nome_original = $_FILES['documento']['name'];
$stmt->bind_param('isss', $licitacao_id, $novo_nome, $nome_original, $titulo_documento);

if ($stmt->execute()) {
    // Redireciona para a página de detalhes com sucesso
    header("Location: detalhe.php?id=$licitacao_id&upload_sucesso=1");
    exit;
} else {
    // Remove arquivo caso falhe a inserção no banco
    if (file_exists($destino)) unlink($destino);
    die("Erro ao salvar registro no banco: " . $conn->error);
}
