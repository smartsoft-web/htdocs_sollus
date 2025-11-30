<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$licitacao_id = intval($_POST['licitacao_id'] ?? 0);

// Remove o pré-cadastro
$stmt = $conn->prepare("DELETE FROM licitacoes_precadastro WHERE fornecedor_id = ? AND licitacao_id = ?");
$stmt->bind_param("ii", $usuario_id, $licitacao_id);
$stmt->execute();

header("Location: fornecedor_licitacoes.php");
exit;
