<?php
session_start();
include 'conexao.php';

$logoPath = 'images/logo.png';
$nomeEmpresa = "SOLLUS OCIDENTAL";

$sql = "SELECT logo_empresa, nome_empresa FROM empresa ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    if (!empty($row['logo_empresa']) && file_exists('uploads/logos/' . $row['logo_empresa'])) {
        $logoPath = 'uploads/logos/' . $row['logo_empresa'];
    }
    if (!empty($row['nome_empresa'])) {
        $nomeEmpresa = $row['nome_empresa'];
    }
}

include 'header.php';
?>

<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-green-100 dark:from-gray-900 dark:to-gray-800">
  <div class="w-full max-w-3xl bg-white dark:bg-gray-900 rounded-xl shadow-2xl overflow-hidden p-8">
    <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo da empresa" class="h-10 mb-6 mx-auto">
    <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-white mb-8">Cadastro de Médico</h2>

    <?php if (!empty($_SESSION['msg_erro'])): ?>
      <p class="text-red-600 mb-4 text-center"><?= htmlspecialchars($_SESSION['msg_erro']) ?></p>
      <?php unset($_SESSION['msg_erro']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['msg_sucesso'])): ?>
      <p class="text-green-600 mb-4 text-center"><?= htmlspecialchars($_SESSION['msg_sucesso']) ?></p>
      <?php unset($_SESSION['msg_sucesso']); ?>
    <?php endif; ?>

    <form action="processa_cadastro_medico.php" method="POST" class="space-y-6">

      <div>
        <label for="nome_completo" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Nome completo <span class="text-red-500">*</span></label>
        <input type="text" name="nome_completo" id="nome_completo" required
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
      </div>

      <div>
        <label for="usuario" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">E-mail (login) <span class="text-red-500">*</span></label>
        <input type="email" name="usuario" id="usuario" required
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="exemplo@dominio.com">
      </div>

      <div>
        <label for="senha" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Senha <span class="text-red-500">*</span></label>
        <input type="password" name="senha" id="senha" required
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="Mínimo 6 caracteres">
      </div>

      <div>
        <label for="crm" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">CRM <span class="text-red-500">*</span></label>
        <input type="text" name="crm" id="crm" required
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="Ex: 123456-SP">
      </div>

      <div>
        <label for="telefone" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Telefone</label>
        <input type="tel" name="telefone" id="telefone"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="(99) 99999-9999">
      </div>

      <div>
        <label for="sexo" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Sexo</label>
        <select name="sexo" id="sexo"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
          <option value="">Selecione</option>
          <option value="Masculino">Masculino</option>
          <option value="Feminino">Feminino</option>
          <option value="Outro">Outro</option>
          <option value="Prefere não dizer">Prefere não dizer</option>
        </select>
      </div>

      <div>
        <label for="cor_raca" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Cor/Raça</label>
        <select name="cor_raca" id="cor_raca"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
          <option value="">Selecione</option>
          <option value="Branco">Branco</option>
          <option value="Preto">Preto</option>
          <option value="Pardo">Pardo</option>
          <option value="Amarelo">Amarelo</option>
          <option value="Indígena">Indígena</option>
          <option value="Outros">Outros</option>
        </select>
      </div>

      <div>
        <label for="deficiencia" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Deficiência</label>
        <select name="deficiencia" id="deficiencia"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
          <option value="Nenhuma">Nenhuma</option>
          <option value="Visual">Visual</option>
          <option value="Auditiva">Auditiva</option>
          <option value="Física">Física</option>
          <option value="Intelectual">Intelectual</option>
          <option value="Múltipla">Múltipla</option>
          <option value="Outra">Outra</option>
        </select>
      </div>

      <div>
        <label for="endereco" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Endereço</label>
        <input type="text" name="endereco" id="endereco"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="Rua, número, complemento">
      </div>

      <div>
        <label for="bairro" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Bairro</label>
        <input type="text" name="bairro" id="bairro"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="Bairro">
      </div>

      <div>
        <label for="cidade" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">Cidade</label>
        <input type="text" name="cidade" id="cidade"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="Cidade">
      </div>

      <div>
        <label for="pais" class="block mb-1 font-medium text-gray-700 dark:text-gray-300">País</label>
        <input type="text" name="pais" id="pais" value="Brasil"
          class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500"
          placeholder="País">
      </div>

      <input type="hidden" name="nivel_acesso" value="medico" />
      <input type="hidden" name="tipo_usuario" value="medico" />

      <button type="submit"
        class="w-full bg-gradient-to-r from-blue-600 to-green-500 hover:from-blue-700 hover:to-green-600 text-white font-semibold px-4 py-2 rounded-md transition">
        Cadastrar Médico
      </button>
    </form>
  </div>
</section>

<?php include 'footer.php'; ?>
