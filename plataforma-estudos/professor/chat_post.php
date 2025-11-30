<?php
session_start();
if (!isset($_SESSION['usuario_id'])) exit;

require '../config/db.php';

if (isset($_POST['mensagem']) && trim($_POST['mensagem']) !== '') {
    $msg = trim($_POST['mensagem']);
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO chat (usuario_id, mensagem) VALUES (?, ?)");
    $stmt->execute([$usuario_id, $msg]);
}
