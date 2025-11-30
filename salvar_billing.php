<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    echo "Erro: usuário não autenticado. <a href='login.php'>Login</a>";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("INSERT INTO dados_bancarios 
  (usuario_id, nome_titular, numero_cartao, validade_mes, validade_ano, cvv, cpf_titular, banco, agencia, conta, tipo_conta) 
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("issssisssss",
  $usuario_id,
  $_POST['nome_titular'],
  $_POST['numero_cartao'],
  $_POST['validade_mes'],
  $_POST['validade_ano'],
  $_POST['cvv'],
  $_POST['cpf_titular'],
  $_POST['banco'],
  $_POST['agencia'],
  $_POST['conta'],
  $_POST['tipo_conta']
);

if ($stmt->execute()) {
  echo "<script>alert('Dados salvos com sucesso!'); window.location.href='billing.php';</script>";
} else {
  echo "Erro: " . $stmt->error;
}
?>
