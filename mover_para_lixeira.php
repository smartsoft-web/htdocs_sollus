<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  echo "Usuário não autenticado.";
  exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$documento_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($documento_id <= 0) {
  echo "ID inválido.";
  exit;
}

// Buscar o documento
$stmt = $conn->prepare("SELECT titulo, conteudo, criado_em FROM documentos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $documento_id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "Documento não encontrado.";
  exit;
}

$documento = $result->fetch_assoc();

// Inserir na lixeira
$insert = $conn->prepare("INSERT INTO lixeira_documentos (usuario_id, titulo, conteudo, criado_em) VALUES (?, ?, ?, ?)");
$insert->bind_param("isss", $usuario_id, $documento['titulo'], $documento['conteudo'], $documento['criado_em']);
$insert->execute();

// Excluir da tabela original
$delete = $conn->prepare("DELETE FROM documentos WHERE id = ? AND usuario_id = ?");
$delete->bind_param("ii", $documento_id, $usuario_id);
$delete->execute();

echo "movido";
?>
