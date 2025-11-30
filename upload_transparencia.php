<?php
require_once 'conexao.php'; // já conecta ao banco

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    
    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === 0) {
        $nomeArquivo = time() . "_" . basename($_FILES['arquivo']['name']);
        $destino = "uploads/" . $nomeArquivo;

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        if (move_uploaded_file($_FILES['arquivo']['tmp_name'], $destino)) {
            $stmt = $conn->prepare("INSERT INTO transparencia (titulo, descricao, arquivo) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $titulo, $descricao, $nomeArquivo);
            $stmt->execute();
            $stmt->close();
            echo "<p style='color:green;'>Arquivo enviado com sucesso!</p>";
        } else {
            echo "<p style='color:red;'>Erro ao enviar o arquivo.</p>";
        }
    } else {
        echo "<p style='color:red;'>Nenhum arquivo selecionado.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Upload de Transparência</title>
</head>
<body>
<h1>Enviar Arquivo para Transparência</h1>
<form action="" method="POST" enctype="multipart/form-data">
    <label>Título:</label><br>
    <input type="text" name="titulo" required><br><br>
    
    <label>Descrição:</label><br>
    <textarea name="descricao"></textarea><br><br>
    
    <label>Arquivo PDF:</label><br>
    <input type="file" name="arquivo" accept="application/pdf" required><br><br>
    
    <button type="submit">Enviar</button>
</form>
</body>
</html>
