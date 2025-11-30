<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
  http_response_code(401);
  exit("Acesso não autorizado");
}

$usuario_id = $_SESSION['usuario_id'];
$documento_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($documento_id <= 0) {
  http_response_code(400);
  exit("ID inválido");
}

// Busca o documento na lixeira
$stmt = $conn->prepare("SELECT titulo, conteudo FROM lixeira_documentos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $documento_id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  http_response_code(404);
  exit("Documento não encontrado");
}

$doc = $result->fetch_assoc();

// Inserir novamente na tabela de documentos
$insert = $conn->prepare("INSERT INTO documentos (usuario_id, titulo, conteudo) VALUES (?, ?, ?)");
$insert->bind_param("iss", $usuario_id, $doc['titulo'], $doc['conteudo']);
$insert->execute();

// Remover da lixeira
$delete = $conn->prepare("DELETE FROM lixeira_documentos WHERE id = ? AND usuario_id = ?");
$delete->bind_param("ii", $documento_id, $usuario_id);
$delete->execute();

echo "restaurado";
