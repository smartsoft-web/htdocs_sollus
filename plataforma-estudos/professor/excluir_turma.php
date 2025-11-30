<?php
session_start();
require __DIR__ . '/../config/db.php'; // conexão PDO

// Verifica login e tipo de usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../login.php");
    exit;
}

$professor_id = $_SESSION['usuario_id'];

// Verifica se veio o ID da turma via GET
$turma_id = $_GET['id'] ?? null;
if (!$turma_id || !is_numeric($turma_id)) {
    die("ID da turma inválido.");
}

// Confirma exclusão com segurança
try {
    // Verifica se a turma pertence a este professor
    $stmt = $pdo->prepare("SELECT id FROM turmas WHERE id = ? AND professor_id = ?");
    $stmt->execute([$turma_id, $professor_id]);
    $turma = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$turma) {
        die("Turma não encontrada ou você não tem permissão para excluir.");
    }

    // Exclui a turma
    $stmt = $pdo->prepare("DELETE FROM turmas WHERE id = ?");
    $stmt->execute([$turma_id]);

    // Redireciona de volta para a lista de turmas com sucesso
    header("Location: turmas.php?msg=Turma excluída com sucesso");
    exit;
} catch (PDOException $e) {
    die("Erro ao excluir turma: " . $e->getMessage());
}
