<?php 
session_start();

include 'header.php'; // inclui o cabeçalho com tailwind + menu, etc
include 'conexao.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Campos obrigatórios do formulário, incluindo 'usuario' (email comercial)
    $camposObrigatorios = [
        'usuario', 'nome_fantasia','razao_social','cnpj','inscricao_estadual','inscricao_municipal',
        'area_atuacao','endereco','bairro','cidade','pais','email_fornecedor',
        'telefone_fornecedor','banco','agencia','digito_agencia','conta',
        'digito_conta','regime','senha','confirma_senha'
    ];

    foreach ($camposObrigatorios as $campo) {
        if (empty(trim($_POST[$campo] ?? ''))) {
            $erro = "Por favor, preencha todos os campos obrigatórios.";
            break;
        }
    }

    if (!$erro && $_POST['senha'] !== $_POST['confirma_senha']) {
        $erro = "As senhas não conferem.";
    }

    // Upload do comprovante bancário (opcional)
    $comprovante_nome = null;
    if (!$erro && !empty($_FILES['comprovante_bancario']['name'])) {
        $permitidos = ['jpg','jpeg','png','pdf'];
        $ext = strtolower(pathinfo($_FILES['comprovante_bancario']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $permitidos)) {
            $erro = "Formato do comprovante bancário não permitido. Use JPG, PNG ou PDF.";
        } else {
            if (!is_dir('uploads/comprovantes')) {
                mkdir('uploads/comprovantes', 0755, true);
            }
            $novo_nome = uniqid('comprov_') . '.' . $ext;
            $destino = 'uploads/comprovantes/' . $novo_nome;
            if (!move_uploaded_file($_FILES['comprovante_bancario']['tmp_name'], $destino)) {
                $erro = "Erro ao enviar o comprovante bancário.";
            } else {
                $comprovante_nome = $novo_nome;
            }
        }
    }

    if (!$erro) {
        // Verifica se já existe usuário com esse e-mail comercial (usuario)
        $stmtCheck = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $usuario = trim($_POST['usuario']);
        $stmtCheck->bind_param("s", $usuario);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->get_result();
        if ($resCheck->num_rows > 0) {
            $erro = "Já existe um fornecedor cadastrado com este usuário (email comercial).";
        }
    }

    if (!$erro) {
        $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $nivel_acesso = 'fornecedores';
        $tipo_usuario = 'fornecedores';

        $stmt = $conn->prepare("INSERT INTO usuarios 
        (usuario, senha, nivel_acesso, tipo_usuario, nome_fantasia, razao_social, cnpj, inscricao_estadual, inscricao_municipal, area_atuacao, endereco, bairro, cidade, pais, telefone, banco, agencia, digito_agencia, conta, digito_conta, regime, comprovante_bancario) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param('ssssssssssssssssssssss',
            $usuario,
            $senha_hash,
            $nivel_acesso,
            $tipo_usuario,
            $_POST['nome_fantasia'],
            $_POST['razao_social'],
            $_POST['cnpj'],
            $_POST['inscricao_estadual'],
            $_POST['inscricao_municipal'],
            $_POST['area_atuacao'],
            $_POST['endereco'],
            $_POST['bairro'],
            $_POST['cidade'],
            $_POST['pais'],
            $_POST['telefone_fornecedor'],
            $_POST['banco'],
            $_POST['agencia'],
            $_POST['digito_agencia'],
            $_POST['conta'],
            $_POST['digito_conta'],
            $_POST['regime'],
            $comprovante_nome
        );

        if ($stmt->execute()) {
            $sucesso = "Fornecedor cadastrado com sucesso! Agora você pode fazer login.";
            $_POST = [];
        } else {
            $erro = "Erro ao cadastrar fornecedor: " . $conn->error;
        }
    }
}
?>

<main class="mt-16 mb-16">
<!-- Formulário HTML -->
<div class="max-w-4xl mx-auto p-8 bg-white dark:bg-gray-900 rounded-lg shadow-lg mt-8">
    <h1 class="text-3xl font-bold mb-8 text-blue-700 dark:text-yellow-400">Cadastro de Fornecedor</h1>

    <?php if ($erro): ?>
        <div class="mb-6 p-4 bg-red-200 dark:bg-red-700 text-red-800 dark:text-red-200 rounded-lg font-semibold"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="mb-6 p-4 bg-green-200 dark:bg-green-700 text-green-800 dark:text-green-200 rounded-lg font-semibold"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="space-y-8" novalidate>
        <!-- Usuário (Email Comercial) -->
        <div>
            <label for="usuario" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Usuário (Email Comercial) *</label>
            <input type="email" id="usuario" name="usuario" required
                value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                placeholder="email@empresa.com"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="nome_fantasia" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Nome Fantasia *</label>
            <input type="text" id="nome_fantasia" name="nome_fantasia" required
                value="<?= htmlspecialchars($_POST['nome_fantasia'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="razao_social" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Razão Social *</label>
            <input type="text" id="razao_social" name="razao_social" required
                value="<?= htmlspecialchars($_POST['razao_social'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="cnpj" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">CNPJ *</label>
            <input type="text" id="cnpj" name="cnpj" required
                value="<?= htmlspecialchars($_POST['cnpj'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="inscricao_estadual" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Inscrição Estadual *</label>
            <input type="text" id="inscricao_estadual" name="inscricao_estadual" required
                value="<?= htmlspecialchars($_POST['inscricao_estadual'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="inscricao_municipal" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Inscrição Municipal *</label>
            <input type="text" id="inscricao_municipal" name="inscricao_municipal" required
                value="<?= htmlspecialchars($_POST['inscricao_municipal'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="area_atuacao" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Área de Atuação *</label>
            <select id="area_atuacao" name="area_atuacao" required
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500">
                <?php
                $areas = [
                    'Medicamentos',
                    'Material medico hospitalar',
                    'Equipamento medico hospitalar',
                    'Material expediente',
                    'Material de limpeza',
                    'Material de informatica',
                    'Material esportivo',
                    'Material odontologico',
                    'Equipamentos de instrumentos musicais',
                    'Equipamento odontologico',
                    'Servico de uniformes',
                    'Servicos graficos',
                    'Servicos de limpeza',
                    'Servicos de locacoes de equipamentos medicos',
                    'Servico de manutencao em equipamentos medicos',
                    'Servico de manutencao em equipamentos odontologicos',
                    'Servicos de alimentacao',
                    'Servico de jardinagem',
                    'Servicos de manutencao e obras',
                    'Servicos medicos',
                    'Outros'
                ];
                $selecionado = $_POST['area_atuacao'] ?? '';
                foreach ($areas as $area) {
                    $sel = ($area === $selecionado) ? 'selected' : '';
                    echo "<option value=\"$area\" $sel>$area</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label for="endereco" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Endereço *</label>
            <input type="text" id="endereco" name="endereco" required
                value="<?= htmlspecialchars($_POST['endereco'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="bairro" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Bairro *</label>
            <input type="text" id="bairro" name="bairro" required
                value="<?= htmlspecialchars($_POST['bairro'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="cidade" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Cidade *</label>
            <input type="text" id="cidade" name="cidade" required
                value="<?= htmlspecialchars($_POST['cidade'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="pais" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">País *</label>
            <input type="text" id="pais" name="pais" required
                value="<?= htmlspecialchars($_POST['pais'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="email_fornecedor" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">E-mail Alternativo *</label>
            <input type="email" id="email_fornecedor" name="email_fornecedor" required
                value="<?= htmlspecialchars($_POST['email_fornecedor'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="telefone_fornecedor" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Telefone *</label>
            <input type="text" id="telefone_fornecedor" name="telefone_fornecedor" required
                value="<?= htmlspecialchars($_POST['telefone_fornecedor'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <h2 class="text-2xl font-semibold mt-12 mb-6 text-blue-700 dark:text-yellow-400">Dados Bancários</h2>

        <div>
            <label for="banco" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Banco *</label>
            <input type="text" id="banco" name="banco" required
                value="<?= htmlspecialchars($_POST['banco'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="agencia" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Agência (Sem o dígito) *</label>
            <input type="text" id="agencia" name="agencia" required
                value="<?= htmlspecialchars($_POST['agencia'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="digito_agencia" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Dígito da agência *</label>
            <input type="text" id="digito_agencia" name="digito_agencia" required
                value="<?= htmlspecialchars($_POST['digito_agencia'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="conta" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Conta (Sem o dígito) *</label>
            <input type="text" id="conta" name="conta" required
                value="<?= htmlspecialchars($_POST['conta'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="digito_conta" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Dígito da conta *</label>
            <input type="text" id="digito_conta" name="digito_conta" required
                value="<?= htmlspecialchars($_POST['digito_conta'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="regime" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Regime *</label>
            <input type="text" id="regime" name="regime" required
                value="<?= htmlspecialchars($_POST['regime'] ?? '') ?>"
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="comprovante_bancario" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Comprovante bancário (JPG, PNG, PDF)</label>
            <input type="file" id="comprovante_bancario" name="comprovante_bancario" accept=".jpg,.jpeg,.png,.pdf"
                class="w-full text-gray-700 dark:text-gray-300" />
        </div>

        <h2 class="text-2xl font-semibold mt-12 mb-6 text-blue-700 dark:text-yellow-400">Cadastre uma senha de acesso</h2>

        <div>
            <label for="senha" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Senha *</label>
            <input type="password" id="senha" name="senha" required
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <div>
            <label for="confirma_senha" class="block font-semibold mb-2 text-gray-900 dark:text-gray-100">Confirme sua senha *</label>
            <input type="password" id="confirma_senha" name="confirma_senha" required
                class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-4 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-500" />
        </div>

        <button type="submit"
            class="mt-8 w-full bg-blue-700 hover:bg-blue-800 dark:bg-yellow-500 dark:hover:bg-yellow-600 text-white dark:text-gray-900 font-bold py-4 rounded-md transition focus:outline-none focus:ring-4 focus:ring-blue-400 dark:focus:ring-yellow-400">
            Cadastrar Fornecedor
        </button>
    </form>
</div>
</main>

<?php include 'footer.php'; ?>
