<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

include 'header.php';
include 'conexao.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = $_POST['username'] ?? '';
    $usuario         = $_POST['usuario'] ?? ''; // email
    $senha           = password_hash($_POST['senha'] ?? '', PASSWORD_DEFAULT);
    $emailzoho       = $_POST['emailzoho'] ?? '';
    $senhazoho       = $_POST['senhazoho'] ?? '';
    $emailmind7      = $_POST['emailmind7'] ?? '';
    $senhamind7      = $_POST['senhamind7'] ?? '';
    $emailtitan      = $_POST['emailtitan'] ?? '';
    $senhatitan      = $_POST['senhatitan'] ?? '';
    $nome_completo   = $_POST['nome_completo'] ?? '';
    $telefone        = $_POST['telefone'] ?? '';
    $cor_raca        = $_POST['cor_raca'] ?? null;
    $sexo            = $_POST['sexo'] ?? null;
    $deficiencia     = $_POST['deficiencia'] ?? 'Nenhuma';

    $nivel_acesso = 'usuario';
    $tipo_usuario = 'usuario';

    $stmt = $conn->prepare("INSERT INTO usuarios (
        username, usuario, senha, emailzoho, senhazoho, emailmind7, senhamind7,
        emailtitan, senhatitan, nome_completo, telefone, cor_raca, sexo, deficiencia,
        nivel_acesso, tipo_usuario
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssssssssssss",
        $username, $usuario, $senha, $emailzoho, $senhazoho, $emailmind7, $senhamind7,
        $emailtitan, $senhatitan, $nome_completo, $telefone, $cor_raca, $sexo,
        $deficiencia, $nivel_acesso, $tipo_usuario
    );

    if ($stmt->execute()) {
        $mensagem = "✅ Usuário cadastrado com sucesso!";
    } else {
        $mensagem = "❌ Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuário</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<main class="flex-1 mt-24 px-4">
  <div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
    <h1 class="text-2xl font-bold text-center mb-6">Cadastrar Novo Usuário</h1>

    <?php if (!empty($mensagem)): ?>
      <div class="mb-4 text-center font-semibold text-green-600"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">

      <div>
        <label class="block font-semibold">Nome de Usuário</label>
        <input type="text" name="username" required class="w-full border p-2 rounded" placeholder="ex: pedro_silva">
      </div>

      <div>
        <label class="block font-semibold">E-mail (login)</label>
        <input type="email" name="usuario" required class="w-full border p-2 rounded" placeholder="exemplo@email.com">
      </div>

      <div>
        <label class="block font-semibold">Senha</label>
        <input type="password" name="senha" required class="w-full border p-2 rounded">
      </div>

      <div>
        <label class="block font-semibold">Nome Completo</label>
        <input type="text" name="nome_completo" required class="w-full border p-2 rounded">
      </div>

      <div>
        <label class="block font-semibold">Telefone</label>
        <input type="text" name="telefone" class="w-full border p-2 rounded" placeholder="00 00000-0000">
      </div>

      

      <div>
        <label class="block font-semibold">Cor/Raça</label>
        <select name="cor_raca" class="w-full border p-2 rounded">
          <option value="">Selecionar</option>
          <option>Branco</option>
          <option>Preto</option>
          <option>Pardo</option>
          <option>Amarelo</option>
          <option>Indígena</option>
          <option>Outros</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold">Sexo</label>
        <select name="sexo" class="w-full border p-2 rounded">
          <option value="">Selecionar</option>
          <option>Masculino</option>
          <option>Feminino</option>
          <option>Outro</option>
          <option>Prefere não dizer</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold">Possui Alguma Deficiência?</label>
        <select name="deficiencia" class="w-full border p-2 rounded">
          <option value="Nenhuma">Nenhuma</option>
          <option>Visual</option>
          <option>Auditiva</option>
          <option>Física</option>
          <option>Intelectual</option>
          <option>Múltipla</option>
          <option>Outra</option>
        </select>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-semibold">
        Cadastrar Usuário
      </button>
    </form>
  </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
