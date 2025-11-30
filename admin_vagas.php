<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$verifica = $conn->prepare("SELECT * FROM usuarios WHERE id = ? AND nivel_acesso = 'admin' AND tipo_usuario = 'admin'");
$verifica->bind_param("i", $usuario_id);
$verifica->execute();
$result = $verifica->get_result();
if ($result->num_rows === 0) {
    die("Acesso restrito a administradores.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $requisitos = $_POST['requisitos'];
    $local = $_POST['local'];

    $stmt = $conn->prepare("INSERT INTO vagas (titulo, descricao, requisitos, local) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $titulo, $descricao, $requisitos, $local);
    $stmt->execute();
    echo "<p style='color:green'>Vaga cadastrada com sucesso.</p>";
}
?>

<h2>Cadastro de Nova Vaga</h2>
<form method="post">
    <label>Título:</label><br>
    <input type="text" name="titulo" required><br>
    
    <label>Descrição:</label><br>
    <textarea name="descricao" required></textarea><br>
    
    <label>Requisitos:</label><br>
    <textarea name="requisitos"></textarea><br>

    <label>Local:</label><br>
    <input type="text" name="local"><br><br>

    <button type="submit">Cadastrar Vaga</button>
</form>
