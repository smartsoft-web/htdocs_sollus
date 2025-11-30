<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["erro" => "Acesso negado."]);
    exit;
}

$termo = trim($_GET['termo'] ?? '');

if ($termo === '') {
    echo json_encode([]);
    exit;
}

// Buscar fornecedores por razao_social da empresa, nome_completo ou usuario
$sql = "
    SELECT u.id, u.nome_completo, u.usuario, e.razao_social
    FROM usuarios u
    LEFT JOIN empresa e ON e.usuario_id = u.id
    WHERE 
        e.razao_social LIKE CONCAT('%', ?, '%')
        OR u.nome_completo LIKE CONCAT('%', ?, '%')
        OR u.usuario LIKE CONCAT('%', ?, '%')
    LIMIT 10
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $termo, $termo, $termo);
$stmt->execute();
$result = $stmt->get_result();

$fornecedores = [];
while ($row = $result->fetch_assoc()) {
    $fornecedores[] = [
        'id' => $row['id'],
        'nome_completo' => $row['nome_completo'],
        'usuario' => $row['usuario'],
        'razao_social' => $row['razao_social']
    ];
}

header('Content-Type: application/json');
echo json_encode($fornecedores);
