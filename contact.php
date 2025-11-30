<?php
// Configurações do banco de dados
$host = "localhost"; 
$dbname = "walas"; 
$username = "root"; 
$password = ""; 

try {
    // Conexão com o banco de dados
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Obter e sanitizar os dados do formulário
        $nome = htmlspecialchars(strip_tags(trim($_POST["name"])));
        $email = htmlspecialchars(strip_tags(trim($_POST["email"])));
        $mensagem = htmlspecialchars(strip_tags(trim($_POST["message"])));

        // Validação básica
        if (empty($nome) || empty($email) || empty($mensagem)) {
            echo json_encode(["status" => "error", "message" => "Por favor, preencha todos os campos."]);
            exit;
        }

        // Inserir dados no banco de dados
        $sql = "INSERT INTO contatos (nome, email, mensagem) VALUES (:nome, :email, :mensagem)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mensagem', $mensagem);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Mensagem enviada com sucesso!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Erro ao enviar a mensagem."]);
        }
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Erro de conexão: " . $e->getMessage()]);
}
?>
