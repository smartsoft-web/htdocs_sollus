<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Apenas usuários comuns podem acessar
$verifica = $conn->prepare("SELECT * FROM usuarios WHERE id = ? AND nivel_acesso = 'usuario' AND tipo_usuario = 'usuario'");
$verifica->bind_param("i", $usuario_id);
$verifica->execute();
$result = $verifica->get_result();
if ($result->num_rows === 0) {
    die("Acesso negado.");
}

// Buscar vagas disponíveis
$vagas = $conn->query("SELECT * FROM vagas ORDER BY data_publicacao DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vaga_id = $_POST['vaga_id'];
    $arquivo = $_FILES['curriculo'];

    if ($arquivo['error'] === 0) {
        $ext = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $permitidos = ['pdf', 'doc', 'docx'];
        if (in_array($ext, $permitidos)) {
            $nome_arquivo = 'curriculos/' . uniqid() . '.' . $ext;
            move_uploaded_file($arquivo['tmp_name'], $nome_arquivo);

            $stmt = $conn->prepare("INSERT INTO candidaturas (usuario_id, vaga_id, caminho_curriculo) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $usuario_id, $vaga_id, $nome_arquivo);
            $stmt->execute();
            echo "<p style='color:green'>Currículo enviado com sucesso!</p>";
        } else {
            echo "<p style='color:red'>Formato de arquivo inválido.</p>";
        }
    }
}
?>

<h2>Enviar Currículo</h2>
<form method="post" enctype="multipart/form-data">
    <label>Selecione a vaga:</label><br>
    <select name="vaga_id" required>
        <?php while ($v = $vagas->fetch_assoc()): ?>
            <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['titulo']) ?> - <?= $v['local'] ?></option>
        <?php endwhile; ?>
    </select><br><br>
    <label>Selecione o currículo (PDF, DOC, DOCX):</label><br>
    <input type="file" name="curriculo" required><br><br>
    <button type="submit">Enviar</button>
</form>
