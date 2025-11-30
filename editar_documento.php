<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
  echo 'Usuário não autenticado';
  exit;
}

$usuario_id = $_SESSION['usuario_id'];
$id = intval($_POST['id'] ?? 0);
$titulo = $_POST['titulo'] ?? '';
$conteudo = $_POST['conteudo'] ?? '';

if ($id <= 0 || empty($titulo) || empty($conteudo)) {
  echo 'Dados inválidos';
  exit;
}

$stmt = $conn->prepare("UPDATE documentos SET titulo = ?, conteudo = ? WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ssii", $titulo, $conteudo, $id, $usuario_id);

if ($stmt->execute()) {
  echo 'atualizado';
} else {
  echo 'Erro ao atualizar';
}
