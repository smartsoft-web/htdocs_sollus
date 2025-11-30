<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  echo 'erro: sessão expirada';
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include 'conexao.php';

  $usuario_id = $_SESSION['usuario_id'];
  $titulo = trim($_POST['titulo'] ?? '');
  $conteudo = trim($_POST['conteudo'] ?? '');

  if ($titulo === '' || $conteudo === '') {
    echo 'erro: campos obrigatórios';
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO documentos (usuario_id, titulo, conteudo) VALUES (?, ?, ?)");
  $stmt->bind_param("iss", $usuario_id, $titulo, $conteudo);

  if ($stmt->execute()) {
    echo 'salvo';
  } else {
    echo 'erro ao salvar';
  }

  $stmt->close();
  $conn->close();
} else {
  echo 'método inválido';
}
?>
