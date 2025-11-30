<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    echo "Acesso negado";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

if (!isset($_POST['id'])) {
    echo "ID não informado";
    exit;
}

$id = intval($_POST['id']);

// Antes de deletar, pode ser interessante validar se o documento pertence ao usuário
$stmt = $conn->prepare("DELETE FROM lixeira_documentos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $usuario_id);
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "deletado";
    } else {
        echo "Documento não encontrado ou você não tem permissão";
    }
} else {
    echo "Erro ao deletar: " . $conn->error;
}
$stmt->close();
$conn->close();
