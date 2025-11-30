<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['nivel_acesso']) || $_SESSION['nivel_acesso'] !== 'admin') {
    header("HTTP/1.1 403 Forbidden");
    echo "Acesso negado. Apenas administradores podem acessar esta página.";
    exit;
}

include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];

// Excluir slide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_slide_id'])) {
    $slide_id = intval($_POST['excluir_slide_id']);

    // Buscar imagem para apagar do servidor
    $stmt = $conn->prepare("SELECT imagem FROM slides_usuarios WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $slide_id, $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $imagem = $row['imagem'];
        $caminhoImagem = "uploads/slides/" . $imagem;
        if (file_exists($caminhoImagem)) {
            unlink($caminhoImagem);
        }
        $delStmt = $conn->prepare("DELETE FROM slides_usuarios WHERE id = ? AND usuario_id = ?");
        $delStmt->bind_param("ii", $slide_id, $usuario_id);
        $delStmt->execute();
        $delStmt->close();
    }
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Inserir novo slide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagem']) && !isset($_POST['excluir_slide_id'])) {
    $legenda = $_POST['legenda'] ?? '';
    $ordem = $_POST['ordem'] ?? 0;

    $nomeImagem = uniqid() . "_" . basename($_FILES["imagem"]["name"]);
    $destino = "uploads/slides/" . $nomeImagem;

    if (!file_exists("uploads/slides")) {
        mkdir("uploads/slides", 0777, true);
    }

    if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $destino)) {
        $stmt = $conn->prepare("INSERT INTO slides_usuarios (usuario_id, imagem, legenda, ordem) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $usuario_id, $nomeImagem, $legenda, $ordem);
        $stmt->execute();
        $stmt->close();
    }
}

// Buscar slides do usuário
$slides = [];
$result = $conn->query("SELECT * FROM slides_usuarios WHERE usuario_id = $usuario_id ORDER BY ordem ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $slides[] = $row;
    }
}
?>

<!-- Aqui você pode continuar com o HTML para listar e gerenciar os slides -->


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Página Principal</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
  <?php include 'header.php'; ?>

  <main class="flex-1 mt-24 px-4">
    <div class="max-w-7xl mx-auto">

      <h1 class="text-2xl font-bold mb-6 text-center">Editar Página Principal - Slides</h1>

      <form method="POST" enctype="multipart/form-data" class="mb-8 bg-white p-6 rounded shadow-md mx-auto max-w-xl">
        <label class="block mb-2 font-semibold">Imagem:</label>
        <input type="file" name="imagem" required class="mb-4 w-full">

        <label class="block mb-2 font-semibold">Legenda:</label>
        <input type="text" name="legenda" class="w-full mb-4 p-2 border rounded">

        <label class="block mb-2 font-semibold">Ordem:</label>
        <input type="number" name="ordem" value="0" class="w-full mb-4 p-2 border rounded">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">
          Enviar Slide
        </button>
      </form>

      <h2 class="text-xl font-semibold mb-4 text-center">Meus Slides</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php foreach ($slides as $slide): ?>
          <div class="bg-white p-4 rounded shadow relative">
            <img src="uploads/slides/<?= htmlspecialchars($slide['imagem']) ?>" class="w-full h-40 object-cover rounded mb-2" alt="Slide imagem">
            <p class="text-sm mb-4"><?= htmlspecialchars($slide['legenda']) ?></p>

            <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este slide?');" class="absolute top-2 right-2">
              <input type="hidden" name="excluir_slide_id" value="<?= $slide['id'] ?>">
              <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-xs">
                Excluir
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </main>

  <?php include 'footer.php'; ?>
</body>
</html>
