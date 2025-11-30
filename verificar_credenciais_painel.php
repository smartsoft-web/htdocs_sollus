<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['temCredenciais' => false]);
    exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("SELECT emailmind7, senhamind7 FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['temCredenciais' => false]);
    exit;
}

$dados = $result->fetch_assoc();

$email = trim($dados['emailmind7']);
$senha = trim($dados['senhamind7']);

if ($email !== '' && $senha !== '') {
    echo json_encode([
        'temCredenciais' => true,
        'email' => $email,
        'senha' => $senha
    ]);
} else {
    echo json_encode(['temCredenciais' => false]);
}
