<?php
session_start();
include 'conexao.php';

header('Content-Type: application/json');

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo json_encode([]);
    exit;
}

// Busca fornecedores pelo nome completo ou usuário com LIKE e nivel_acesso = 'fornecedores'
$stmt = $conn->prepare("SELECT id, nome_completo AS nome, usuario FROM usuarios WHERE nivel_acesso = 'fornecedores' AND (nome_completo LIKE CONCAT('%', ?, '%') OR usuario LIKE CONCAT('%', ?, '%')) LIMIT 10");
$stmt->bind_param('ss', $q, $q);
$stmt->execute();
$result = $stmt->get_result();

$fornecedores = [];
while ($row = $result->fetch_assoc()) {
    $fornecedores[] = $row;
}

echo json_encode($fornecedores);
