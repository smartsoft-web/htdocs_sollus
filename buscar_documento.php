<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
  http_response_code(403);
  echo json_encode(["erro" => "Não autorizado"]);
  exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$documento_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($documento_id <= 0) {
  http_response_code(400);
  echo json_encode(["erro" => "ID inválido"]);
  exit;
}

$stmt = $conn->prepare("SELECT titulo, conteudo FROM documentos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $documento_id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  http_response_code(404);
  echo json_encode(["erro" => "Documento não encontrado"]);
  exit;
}

$doc = $result->fetch_assoc();
echo json_encode($doc);
