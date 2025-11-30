-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23/07/2025 às 19:49
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistema_login1`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `1candidaturas`
--

CREATE TABLE `1candidaturas` (
  `id` int(11) NOT NULL,
  `vaga_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `nome_completo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `curriculo` varchar(255) DEFAULT NULL,
  `data_envio` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `1licitacao_fornecedor`
--

CREATE TABLE `1licitacao_fornecedor` (
  `id` int(11) NOT NULL,
  `licitacao_id` int(11) NOT NULL,
  `fornecedor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `1licitacoes`
--

CREATE TABLE `1licitacoes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `data_publicacao` date DEFAULT NULL,
  `status` enum('Aberta','Encerrada') DEFAULT 'Aberta',
  `arquivo_pdf` varchar(255) DEFAULT NULL,
  `criado_por` int(11) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `1vagas`
--

CREATE TABLE `1vagas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `requisitos` text DEFAULT NULL,
  `localizacao` varchar(255) DEFAULT NULL,
  `data_criacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `2licitacoes`
--

CREATE TABLE `2licitacoes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `data_abertura` date NOT NULL,
  `data_fechamento` date NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `assinaturas_documentos`
--

CREATE TABLE `assinaturas_documentos` (
  `id` int(11) NOT NULL,
  `documento_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `nome_assinatura` varchar(255) DEFAULT NULL,
  `data_assinatura` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `candidaturas`
--

CREATE TABLE `candidaturas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `vaga_id` int(11) DEFAULT NULL,
  `caminho_curriculo` varchar(255) DEFAULT NULL,
  `data_envio` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `candidaturas`
--

INSERT INTO `candidaturas` (`id`, `usuario_id`, `vaga_id`, `caminho_curriculo`, `data_envio`) VALUES
(1, 9, 1, 'curriculos/6880f35108434.pdf', '2025-07-23 11:36:01');

-- --------------------------------------------------------

--
-- Estrutura para tabela `contatos`
--

CREATE TABLE `contatos` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `assunto` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `data_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `contatos`
--

INSERT INTO `contatos` (`id`, `nome`, `email`, `assunto`, `mensagem`, `data_envio`) VALUES
(1, 'teste', 'pedroweiner.ans@gmail.com', '1', '1', '2025-07-17 17:52:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `documentos`
--

CREATE TABLE `documentos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `conteudo` longtext NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `documentos`
--

INSERT INTO `documentos` (`id`, `usuario_id`, `titulo`, `conteudo`, `criado_em`) VALUES
(16, 4, 'Proposta Técnica e Comercial – Sistema Integrado Arena Park', '<h3>1. Introdução</h3><p>A presente proposta visa apresentar a solução completa da <strong>SmartSoft Solutions</strong> para a gestão de entidades esportivas, clubes, escolas e projetos sociais, integrando todos os módulos operacionais em uma única plataforma intuitiva, moderna e responsiva. Através da nossa solução, será possível automatizar processos, aumentar o controle interno e otimizar a comunicação com alunos, atletas, pais e responsáveis.</p><h3>2. Objetivo</h3><p>Implementar um sistema que permita:</p><ul><li>Gerenciamento completo de usuários, turmas e eventos.</li><li>Controle de presença por dia e hora.</li><li>Exibição de campeonatos e placares.</li><li>Criação de relatórios de desempenho.</li><li>Upload de documentos, provas e regulamentos.</li><li>Integração com ferramentas externas como WhatsApp e sistemas de licitação.</li></ul><h3>3. Módulos da Solução</h3><h4>3.1 Módulo Administrativo</h4><p>Permite o cadastro e controle de usuários administrativos, com diferentes níveis de permissão, histórico de ações, log de atividades e gerenciamento de tempo de uso e renovação.</p><h4>3.2 Módulo de Usuários</h4><p>Cadastro completo de alunos, professores, responsáveis e membros. Cada perfil possui campos como nome completo, biografia, contatos, redes sociais, documentos, turmas e histórico.</p><h4>3.3 Módulo de Documentos</h4><p>Permite gerar documentos em tempo real com editor de texto avançado. Os documentos podem conter imagens, listas, formatação completa e botões interativos. Também há suporte a cabeçalho com logo e dados da empresa, além da exportação para PDF com numeração de páginas.</p><h4>3.4 Módulo de Jogos e Campeonatos</h4><p>Cadastro de campeonatos, fases, clubes e jogos, com controle de placares, horários, locais, fases eliminatórias e filtros por status.</p><h4>3.5 Módulo Investigativo (Premium)</h4><p>Consulta a dados avançados de empresas (CNPJ), pessoas físicas (CPF), veículos, imóveis e mais. Integrado com sistemas como Serasa, BACEN e Receita Federal. Acesso restrito com controle de credenciais e segurança de dados.</p><h4>3.6 Módulo de Licitações (Premium)</h4><p>Integração com plataformas como <strong>Effecti</strong> e <strong>BLL Compras</strong>, permitindo o acompanhamento de oportunidades, geração automática de propostas e notificações por setor.</p><h3>4. Responsividade e Acessibilidade</h3><p>O sistema utiliza <strong>Tailwind CSS</strong> com design responsivo, compatível com dispositivos móveis, tablets e desktops. Além disso, conta com <strong>modo de alto contraste</strong> para acessibilidade, leitura por leitores de tela e fontes aumentadas quando necessário.</p><h3>5. Segurança</h3><ul><li>Todas as páginas requerem autenticação via sessão.</li><li>Senhas criptografadas com algoritmo seguro.</li><li>Validação de permissões e controle de acessos.</li><li>Logs de auditoria.</li></ul><h3>6. Suporte e Treinamento</h3><ul><li>Suporte técnico via WhatsApp e e-mail.</li><li>Vídeos tutoriais e manual de uso.</li><li>Atualizações constantes com novas funcionalidades.</li><li>Treinamento inicial remoto incluído.</li></ul><h3>7. Considerações Finais</h3><p>Nosso objetivo é entregar uma solução confiável, escalável e personalizada para o seu projeto. A Arena Park Sistemas tem experiência no setor esportivo e educacional, com foco na inovação e facilidade de uso.</p><p>Agradecemos a oportunidade e estamos à disposição para tirar dúvidas ou realizar uma demonstração personalizada.</p>', '2025-07-14 22:15:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `documentos1`
--

CREATE TABLE `documentos1` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `texto` longtext NOT NULL,
  `criado_por` int(11) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `documentos_gerados`
--

CREATE TABLE `documentos_gerados` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `conteudo` longtext NOT NULL,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresa`
--

CREATE TABLE `empresa` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nome_empresa` varchar(150) NOT NULL,
  `razao_social` varchar(150) DEFAULT NULL,
  `nome_administrador` varchar(150) NOT NULL,
  `cnpj` varchar(20) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `endereco` text DEFAULT NULL,
  `logo_empresa` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `empresa`
--

INSERT INTO `empresa` (`id`, `usuario_id`, `nome_empresa`, `razao_social`, `nome_administrador`, `cnpj`, `telefone`, `endereco`, `logo_empresa`, `created_at`, `updated_at`) VALUES
(1, 4, 'Sollus Ocidental', 'Desenvolvimento de Software', 'Michael Walas', '14.334.879/0001-12', '(14) 33487-9000', 'Praça Nossa Senhora da Conceição, n° 75, Sobreloja 22 Centro, Queimados/RJ – CEP 26.325-380', 'uploads/logos/logo_usuario_4.png', '2025-07-13 17:31:40', '2025-07-17 17:27:09');

-- --------------------------------------------------------

--
-- Estrutura para tabela `licitacao_documentos`
--

CREATE TABLE `licitacao_documentos` (
  `id` int(11) NOT NULL,
  `licitacao_id` int(11) NOT NULL,
  `arquivo` varchar(255) NOT NULL,
  `nome_original` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `titulo` varchar(255) NOT NULL DEFAULT '',
  `enviado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `descricao` text NOT NULL DEFAULT '',
  `fase` varchar(50) NOT NULL DEFAULT 'Documental'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `licitacao_empresa`
--

CREATE TABLE `licitacao_empresa` (
  `id` int(11) NOT NULL,
  `licitacao_id` int(11) NOT NULL,
  `empresa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `licitacao_fornecedor`
--

CREATE TABLE `licitacao_fornecedor` (
  `id` int(11) NOT NULL,
  `licitacao_id` int(11) NOT NULL,
  `fornecedor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `licitacoes`
--

CREATE TABLE `licitacoes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `data_abertura` date NOT NULL,
  `data_fechamento` date NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `fase` varchar(50) DEFAULT 'Documental',
  `empresa_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `licitacoes`
--

INSERT INTO `licitacoes` (`id`, `titulo`, `descricao`, `data_abertura`, `data_fechamento`, `criado_em`, `fase`, `empresa_id`) VALUES
(12, 'TESTE', 'TESTE 1', '2025-07-18', '2025-07-19', '2025-07-18 09:51:17', 'Financeira', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `licitacoes_documentos_fornecedores`
--

CREATE TABLE `licitacoes_documentos_fornecedores` (
  `id` int(11) NOT NULL,
  `licitacao_id` int(11) NOT NULL,
  `fornecedor_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `arquivo` varchar(255) NOT NULL,
  `enviado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `licitacoes_documentos_fornecedores`
--

INSERT INTO `licitacoes_documentos_fornecedores` (`id`, `licitacao_id`, `fornecedor_id`, `titulo`, `arquivo`, `enviado_em`) VALUES
(1, 12, 8, 'teste envio', '687a24d94e911.pdf', '2025-07-18 10:41:29'),
(2, 12, 8, 'teste envio', '687a24f7c5b70.pdf', '2025-07-18 10:41:59');

-- --------------------------------------------------------

--
-- Estrutura para tabela `licitacoes_precadastro`
--

CREATE TABLE `licitacoes_precadastro` (
  `id` int(11) NOT NULL,
  `fornecedor_id` int(11) NOT NULL,
  `licitacao_id` int(11) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pendente','aprovado','rejeitado') DEFAULT 'pendente',
  `observacoes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `licitacoes_precadastro`
--

INSERT INTO `licitacoes_precadastro` (`id`, `fornecedor_id`, `licitacao_id`, `data_cadastro`, `status`, `observacoes`) VALUES
(6, 8, 12, '2025-07-18 10:16:50', 'pendente', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `lixeira_documentos`
--

CREATE TABLE `lixeira_documentos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `conteudo` longtext NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens_contato`
--

CREATE TABLE `mensagens_contato` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `assunto` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `data_envio` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `microsoft`
--

CREATE TABLE `microsoft` (
  `id` int(11) NOT NULL,
  `nome_licenca` varchar(150) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `licencas` varchar(255) DEFAULT NULL,
  `chave_ativacao` varchar(255) DEFAULT NULL,
  `obs` text DEFAULT NULL,
  `chave_secundaria` varchar(255) DEFAULT NULL,
  `unidades` varchar(255) DEFAULT NULL,
  `funcionalidades` text DEFAULT NULL,
  `como_ativar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `microsoft`
--

INSERT INTO `microsoft` (`id`, `nome_licenca`, `usuario_id`, `licencas`, `chave_ativacao`, `obs`, `chave_secundaria`, `unidades`, `funcionalidades`, `como_ativar`) VALUES
(8, 'Dynamics 365 Customer Engagement Plan IUR for Partners', 4, NULL, '73VVN-K6TXC-HTXQ7-YP3MQ-FM2WF', 'CSP 1 ANO', '', '5', 'O Dynamics 365 Customer Engagement Plan IUR (Internal Use Rights) para parceiros Microsoft é um benefício oferecido através do programa Microsoft Partner Network (hoje Microsoft Cloud Partner Program). Ele concede licenças gratuitas para uso interno, com o objetivo de ajudar parceiros a operar, demonstrar e vender soluções Dynamics 365.', 'https://signup.microsoft.com/get-started/setupKey?ali=1&bac=1&signedinuser=michael@walassilva.onmicrosoft.com'),
(20, 'Dynamics 365 Customer Engagement Plan IUR for Partners', 4, NULL, '73VVN-K6TXC-HTXQ7-YP3MQ-FM2WF', 'CSP 1 ANO', '', '5', 'O Dynamics 365 Customer Engagement Plan IUR (Internal Use Rights) para parceiros Microsoft é um benefício oferecido através do programa Microsoft Partner Network (hoje Microsoft Cloud Partner Program). Ele concede licenças gratuitas para uso interno, com o objetivo de ajudar parceiros a operar, demonstrar e vender soluções Dynamics 365.', 'https://signup.microsoft.com/get-started/setupKey?ali=1&bac=1&signedinuser=michael@walassilva.onmicrosoft.com'),
(21, 'Windows 10 Pro', 4, NULL, 'VK7JG-NPHTM-C97JM-9MPGT-3V66T', 'CSP 1 ANO', '', '1', 'Sistema Operacional', 'https://docs.google.com/document/d/128OjsJyM04GGu-e746Nw9ArPlJZkaDuzbXl_2zK0kQs/edit?usp=sharing'),
(22, 'Windows 11 Pro', 4, NULL, 'W269N-WFGWX-YVC9B-4J6C9-T83GX', 'CSP 1 ANO', '', '1', 'Sistema Operacional', 'https://signup.microsoft.com/get-started/setupKey?ali=1&bac=1&signedinuser=michael@walassilva.onmicrosoft.com'),
(23, 'Office 2019 Pro Plus', 4, NULL, 'NMMKJ-6RK4F-KMJVX-8D9MJ-6MWKP', 'KMS', 'VQ9DP-NVHPH-T9HJC-J9PDT-KTQRG', '10', 'Pacote Office', 'https://www.microsoft.com/en-us/download/details.aspx?id=49117'),
(24, 'Windows Server 2022 Standard', 4, NULL, 'FXYTK-NJJ8C-GB6DW-3DYQT-6F7TH', 'KMS', '', '2', 'Sistema Operacional para Servidor', ''),
(25, 'Windows Server 2022 Datacenter', 4, NULL, 'WX4NM-KYWYW-QJJR4-XV3QB-6VM33', 'KMS', '', '2', 'Sistema Operacional para Servidor', ''),
(26, 'Windows Server 2019 Standard', 4, NULL, 'N69G4-B89J2-4G8F4-WWYCC-J464C', 'KMS', '', '2', 'Sistema Operacional para Servidor', ''),
(27, 'Office 2021 Pro Plus LTSC', 4, NULL, 'FXYTK-NJJ8C-GB6DW-3DYQT-6F7TH', 'KMS', '', '100', 'Pacote Office', 'https://docs.google.com/document/d/1WPklMKDDFhBrt0MkoYtowXRXZsrI-x1LAkdIp6yRtDg/edit?usp=sharing'),
(28, 'Office 2019 Pro Plus', 4, NULL, 'NMMKJ-6RK4F-KMJVX-8D9MJ-6MWKP', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1WPklMKDDFhBrt0MkoYtowXRXZsrI-x1LAkdIp6yRtDg/edit?usp=sharing'),
(29, 'Office 2021 Standard', 4, NULL, 'KNH8D-FGHT4-T8RK3-CTDYJ-K2HT4', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1WPklMKDDFhBrt0MkoYtowXRXZsrI-x1LAkdIp6yRtDg/edit?usp=sharing'),
(30, 'Office 2019 Standard', 4, NULL, '6NWWJ-YQWMR-QKGCB-6TMB3-9D9HK', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1WPklMKDDFhBrt0MkoYtowXRXZsrI-x1LAkdIp6yRtDg/edit?usp=sharing'),
(31, 'Office 2016 Pro Plus', 4, NULL, 'XQNVK-8JYDB-WJ9W3-YJ8YR-WFG99', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1WPklMKDDFhBrt0MkoYtowXRXZsrI-x1LAkdIp6yRtDg/edit?usp=sharing'),
(32, 'Office 2016 Standard', 4, NULL, 'JNRGM-WHDWX-FJJG3-K47QV-DRTFM', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1WPklMKDDFhBrt0MkoYtowXRXZsrI-x1LAkdIp6yRtDg/edit?usp=sharing'),
(33, 'Office LTSC 2021 Standard', 4, NULL, 'KNH8D-FGHT4-T8RK3-CTDYJ-K2HT4', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1HlCOCpItx4LOqfN0jVzYEn8AgNKYI-3g0o8ZuIz8-0o/edit?usp=sharing'),
(34, 'Office LTSC 2019 Pro Plus', 4, NULL, 'NMMKJ-6RK4F-KMJVX-8D9MJ-6MWKP', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1HlCOCpItx4LOqfN0jVzYEn8AgNKYI-3g0o8ZuIz8-0o/edit?usp=sharing'),
(35, 'Office LTSC 2019 Standard', 4, NULL, '6NWWJ-YQWMR-QKGCB-6TMB3-9D9HK', 'KMS', '', '30', 'Pacote Office', 'https://docs.google.com/document/d/1HlCOCpItx4LOqfN0jVzYEn8AgNKYI-3g0o8ZuIz8-0o/edit?usp=sharing'),
(36, 'Office 2021 Pro Plus', 4, NULL, 'FXYTK-NJJ8C-GB6DW-3DYQT-6F7TH', 'KMS', '', '5', 'Pacote Office', 'https://docs.google.com/document/d/1HlCOCpItx4LOqfN0jVzYEn8AgNKYI-3g0o8ZuIz8-0o/edit?usp=sharing'),
(37, 'Advanced Threat Analytics Client Management License', 4, NULL, 'CHTVY-GNB2H-RCJQF-7QW9Q-KKX9J', 'NÃO CSP', '', '10', 'A Advanced Threat Analytics (ATA) Client Management License era parte da solução de segurança local da Microsoft chamada Microsoft Advanced Threat Analytics (ATA). Essa solução foi projetada para detectar ameaças cibernéticas avançadas, ataques internos e riscos de segurança em tempo real, baseada em comportamentos.', ''),
(38, 'Dynamics CRM Workgroup Server 2016', 4, NULL, '7CGYN-F4M67-74X96-HTY7M-BBJRK', 'NÃO CSP', '', '1', 'O Dynamics CRM Workgroup Server 2016 é uma edição limitada do Microsoft Dynamics CRM Server, voltada para pequenas empresas ou ambientes de teste. Ele foi disponibilizado como uma opção mais acessível e com recursos reduzidos em comparação à edição Standard ou Enterprise.', ''),
(39, 'Exchange Server Standard 2019', 4, NULL, 'G3FMN-FGW6B-MQ9VW-YVFV8-292KP', 'NÃO CSP', '', '1', 'O Microsoft Exchange Server Standard 2019 é a edição on-premises (local) do servidor de e-mails da Microsoft voltada para pequenas e médias empresas que precisam de recursos empresariais de e-mail, calendário, contatos e colaboração, mas sem a escala da edição Enterprise.', ''),
(40, 'Microsoft Endpoint Configmgr (current branch)', 4, NULL, 'BXH69-M62YX-QQD6R-3GPWX-8WMFY', 'NÃO CSP', '', '30', 'O Microsoft Endpoint Configuration Manager (current branch) — também conhecido como ConfigMgr ou anteriormente como System Center Configuration Manager (SCCM) — é uma plataforma de gerenciamento local (on-premises) usada para gerenciar dispositivos Windows, macOS, Linux, servidores e dispositivos móveis de forma centralizada.', ''),
(41, 'Microsoft Office 365 E3', 4, NULL, 'KNDHM-QBKY2-PRDCW-V44GD-M7RMC', 'NÃO CSP', '', '10', 'O Microsoft Office 365 E3 é um plano empresarial intermediário da Microsoft que combina os aplicativos do Office completos, serviços em nuvem e recursos de segurança e conformidade. Ele é amplamente utilizado por empresas que precisam de produtividade moderna com controle administrativo avançado.', ''),
(42, 'Office 2019 Pro Plus', 4, NULL, 'M8XDC-FNX66-QJ6M2-V4QX2-VFVPT', 'NÃO CSP', '', '5', 'Pacote Office', ''),
(43, 'Project Professional 2019', 4, NULL, 'DKNH3-XVCJJ-6W8MY-M3CDV-M4JJK', 'NÃO CSP', '', '10', 'O Project Professional 2019 é a versão local (on-premises) do Microsoft Project, a ferramenta da Microsoft voltada para gerenciamento de projetos. Ele é ideal para gerentes de projeto que precisam planejar, acompanhar e comunicar o progresso de projetos com cronogramas detalhados, gráficos de Gantt, recursos e orçamentos.', ''),
(44, 'SharePoint Server 2019 Enterprise', 4, NULL, '7G7R6-N6QJC-JFPJX-CK8WX-66QW4', 'NÃO CSP', '', '1', 'O SharePoint Server 2019 Enterprise é a edição local (on-premises) da plataforma colaborativa da Microsoft, voltada para grandes empresas que precisam de recursos avançados de colaboração, gerenciamento de conteúdo, intranet, automação de processos e integração com outros sistemas corporativos.', ''),
(45, 'SQL Server 2019 Standard Edition - Per Core', 4, NULL, 'K9RQK-38GNC-4TM2M-PTXX2-YKQJP', 'NÃO CSP', '', '2', 'O SQL Server 2019 Standard Edition - Per Core é uma edição do banco de dados Microsoft SQL Server que oferece recursos robustos para cargas de trabalho corporativas de pequeno e médio porte, com licenciamento baseado no número de núcleos (cores) do processador do servidor.', ''),
(46, 'Windows 10 Enterprise', 4, NULL, 'YQJCD-PNWD7-2QYHV-WMFQY-FGDF4', 'NÃO CSP', '', '30', 'Sistema Operacional', ''),
(47, 'Windows 10 Enterprise LTSC 2019', 4, NULL, 'WBRTB-KNXK7-6M7QC-7QFFP-PG3CC', 'NÃO CSP', '', '30', 'Sistema Operacional Empresarial', ''),
(48, 'Windows 10 Enterprise LTSC 2021', 4, NULL, '2Y2GN-JD3FC-7Y3PJ-H22VX-3RWTC', 'NÃO CSP', '', '30', 'Sistema Operacional Empresarial', ''),
(49, 'Windows 10 Enterprise N LTSC 2019', 4, NULL, 'N8VR9-HBF23-GHYF8-YX3K6-CG3CG', 'NÃO CSP', '', '30', 'Sistema Operacional Empresarial', ''),
(50, 'Windows 10 Enterprise N LTSC 2021', 4, NULL, '674YT-DNJMX-FYMQB-3MRG9-6CT2T', 'NÃO CSP', '', '30', 'Sistema Operacional Empresarial', ''),
(51, 'Windows 10 Pro', 4, NULL, 'NG2CW-CTP7D-WB4F7-B2FT9-6CQGT', 'NÃO CSP', '', '100', 'Sistema Operacional', ''),
(52, 'Windows 11 Enterprise', 4, NULL, 'YQJCD-PNWD7-2QYHV-WMFQY-FGDF4', 'NÃO CSP', '', '100', 'Sistema Operacional Empresarial', ''),
(53, 'Windows 11 Pro', 4, NULL, 'NG2CW-CTP7D-WB4F7-B2FT9-6CQGT', 'NÃO CSP', '', '10', 'Sistema Operacional', ''),
(54, 'Windows Embedded 8.1 Industry Enterprise', 4, NULL, 'YKTWB-XN2VV-984Q4-JTXKK-YDVRV', 'NÃO CSP', '', '30', 'Versão especializada do Windows 8.1 para dispositivos embarcados e industriais', ''),
(55, 'Windows Embedded POSReady 7', 4, NULL, '38RPY-RB8W3-B324Q-3Y96C-8C4CQ', 'NÃO CSP', '', '30', 'Versão especializada do Windows 7 para dispositivos de ponto de venda (POS)', ''),
(56, 'Windows Server 2019 Essentials', 4, NULL, 'N9VW6-3HYJW-68Y46-KT44F-GX2KD', 'NÃO CSP', '', '50', 'Windows Server para pequenas empresas (até 25 usuários e 50 dispositivos)', ''),
(57, 'Windows Server 2019 Remote Desktop Services CALs', 4, NULL, '32NJC-FY74T-VMY4M-23PK2-J4623', 'NÃO CSP', '', '50', 'Licenças de acesso remoto para Windows Server 2019', ''),
(58, 'Windows Server 2019 Standard', 4, NULL, 'WTQWP-XN82K-VG2CP-7C64W-78T33', 'NÃO CSP', '', '2', 'Sistema Operacional para Servidor', ''),
(59, 'Windows Server 2022 per Core', 4, NULL, 'WX4NM-KYWYW-QJJR4-XV3QB-6VM33', 'NÃO CSP', '', '2', 'Licenciamento baseado em núcleos físicos para Windows Server 2022', ''),
(60, 'Windows 11 Home', 4, NULL, 'TX9XD-98N7V-6WMQ6-BX7FG-H8Q99', 'NÃO CSP', '', '10', 'Sistema Operacional', ''),
(61, 'Windows 11 Pro N', 4, NULL, 'MH37W-N47XK-V7XM9-C7227-GCQG9', 'NÃO CSP', '', '10', 'Sistema Operacional Empresarial', ''),
(62, 'Windows 11 Education', 4, NULL, 'NW6C2-QMPVW-D7KKK-3GKT6-VCFB2', 'NÃO CSP', '', '10', 'Sistema Operacional Educacional', ''),
(63, 'Windows 11 Pro Education', 4, NULL, '6TP4R-GNPTD-KYYHQ-7B7DP-J447Y', 'NÃO CSP', '', '10', 'Sistema Operacional Educacional', ''),
(64, 'Windows 11 Pro for Workstations', 4, NULL, 'DXG7C-N36C4-C4HTG-X4T3X-2YV77', 'NÃO CSP', '', '10', 'Sistema Operacional para Workstations', ''),
(65, 'Microsoft Visio Professional 2019', 4, NULL, '9PYF8-2HTR8-7M8F2-YYH3P-XGFGC', 'NÃO CSP', '', '5', 'Ferramenta para criação de diagramas e fluxogramas profissionais', 'https://www.microsoft.com/en-us/microsoft-365/visio/flowchart-software'),
(66, 'Microsoft Project Standard 2019', 4, NULL, 'CQ9TW-69WGH-BWFGX-YM49Y-VQQMF', 'NÃO CSP', '', '5', 'Software para gerenciamento de projetos', 'https://www.microsoft.com/en-us/microsoft-365/project/project-management-software'),
(67, 'Microsoft Teams', 4, NULL, 'M1Q8G-KQ29T-YVTTX-YB6JM-KTX33', 'CSP 1 ANO', '', '50', 'Plataforma de comunicação e colaboração', 'https://teams.microsoft.com/downloads'),
(68, 'Microsoft Azure Active Directory Premium P1', 4, NULL, 'FJW9M-3H38M-2XYRQ-YV9HC-PT3T3', 'CSP 1 ANO', '', '10', 'Serviço de gerenciamento de identidade e acesso na nuvem', 'https://azure.microsoft.com/services/active-directory/'),
(69, 'Microsoft Defender for Endpoint', 4, NULL, 'DH2QT-KHFX3-V3CGT-VF9X7-H9HKP', 'CSP 1 ANO', '', '20', 'Solução de segurança avançada para endpoints', 'https://www.microsoft.com/security/business/endpoint-security/microsoft-defender-endpoint'),
(70, 'Microsoft Exchange Online Plan 1', 4, NULL, '9NJ3T-TW86M-T2Z3Y-8FJKR-9Q24V', 'CSP 1 ANO', '', '15', 'Solução de e-mail hospedado na nuvem', 'https://products.office.com/exchange/exchange-online'),
(71, 'Microsoft Power BI Pro', 4, NULL, '9PTQF-RX8H2-YC2YQ-FG2M7-JD9W9', 'CSP 1 ANO', '', '25', 'Plataforma de análise de dados e visualização interativa', 'https://powerbi.microsoft.com/pro/'),
(72, 'Microsoft Intune', 4, NULL, 'D2D7W-B89VQ-9YJ2T-7PT6J-DRQVR', 'CSP 1 ANO', '', '40', 'Solução de gerenciamento de dispositivos móveis e aplicativos', 'https://www.microsoft.com/en-us/microsoft-365/enterprise-mobility-security/microsoft-intune'),
(73, 'Microsoft Dynamics 365 Finance', 4, NULL, 'F2C9M-T9WYT-YQJ3P-3CMYH-T4V3C', 'CSP 1 ANO', '', '10', 'Solução ERP para gestão financeira e operações', 'https://dynamics.microsoft.com/en-us/finance/'),
(74, 'Microsoft Dynamics 365 Sales', 4, NULL, 'CY3TY-VJWJH-7JMYM-R9FTM-VC7HR', 'CSP 1 ANO', '', '10', 'Solução para automação de vendas e CRM', 'https://dynamics.microsoft.com/en-us/sales/'),
(75, 'Microsoft Dynamics 365 Customer Service', 4, NULL, 'CQW23-FTYV7-R8PT9-VG39W-K8JYT', 'CSP 1 ANO', '', '10', 'Solução para gerenciamento de atendimento ao cliente e suporte', 'https://dynamics.microsoft.com/en-us/customer-service/'),
(76, 'Microsoft Dynamics 365 Marketing', 4, NULL, 'JHK87-RTY6F-VCXZS-PLMN9-OKJHT', 'CSP 1 ANO', '', '10', 'Solução para automação de marketing e campanhas', 'https://dynamics.microsoft.com/en-us/marketing/'),
(77, 'Microsoft SharePoint Online Plan 2', 4, NULL, 'QWERT-YUIOP-ASDFG-HJKLZ-XCVBN', 'CSP 1 ANO', '', '20', 'Plataforma colaborativa para gerenciamento de conteúdo e intranet', 'https://www.microsoft.com/sharepoint'),
(78, 'Microsoft Office 365 Business Premium', 4, NULL, 'PLMKO-IUYTRE-WQASZX-CVBNML-KJHGF', 'CSP 1 ANO', '', '50', 'Suite de aplicativos de produtividade com serviços em nuvem', 'https://www.microsoft.com/microsoft-365/business'),
(79, 'Microsoft Windows Server CAL', 4, NULL, 'ZXCVB-NMASD-FGHJK-LQWER-TYUIP', 'NÃO CSP', '', '100', 'Licenças de acesso para clientes ao Windows Server', ''),
(80, 'Microsoft SQL Server Enterprise', 4, NULL, 'DFGHJ-KLQWZ-XCVBN-MPOIU-YTREW', 'NÃO CSP', '', '5', 'Sistema gerenciador de banco de dados empresarial', ''),
(81, 'Microsoft Visual Studio Enterprise', 4, NULL, 'GHJKL-ZXCVB-NMASD-FGHTR-YUIOP', 'NÃO CSP', '', '20', 'IDE completa para desenvolvimento de software', 'https://visualstudio.microsoft.com/vs/enterprise/'),
(82, 'Microsoft Project Online Professional', 4, NULL, 'JKLZX-CVBNM-ASDFG-HYTRE-WQOPI', 'CSP 1 ANO', '', '10', 'Solução online para gerenciamento e planejamento de projetos', 'https://www.microsoft.com/project'),
(83, 'Microsoft PowerApps Plan 1', 4, NULL, 'QAZWS-XEDCR-FVTGB-YHNUJ-MKLOP', 'CSP 1 ANO', '', '30', 'Plataforma para criação de aplicativos empresariais personalizados', 'https://powerapps.microsoft.com'),
(84, 'Microsoft Flow (Power Automate)', 4, NULL, 'PLMKJ-NHBGV-FCDER-XSWZA-QWERT', 'CSP 1 ANO', '', '30', 'Automação de processos e fluxos de trabalho', 'https://flow.microsoft.com');

-- --------------------------------------------------------

--
-- Estrutura para tabela `painel_investigativo`
--

CREATE TABLE `painel_investigativo` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(150) NOT NULL,
  `observacoes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `planos`
--

CREATE TABLE `planos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nome_plano` varchar(50) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `planos`
--

INSERT INTO `planos` (`id`, `usuario_id`, `nome_plano`, `criado_em`) VALUES
(1, 4, 'X', '2025-07-13 13:53:24'),
(2, 4, 'X', '2025-07-13 13:56:37');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sites_usuarios`
--

CREATE TABLE `sites_usuarios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `dominio_primario` varchar(255) DEFAULT NULL,
  `dominio_secundario` varchar(255) DEFAULT NULL,
  `servidor` varchar(255) DEFAULT NULL,
  `inicio_hospedagem` date DEFAULT NULL,
  `fim_hospedagem` date DEFAULT NULL,
  `inicio_dominio` date DEFAULT NULL,
  `fim_dominio` date DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `sites_usuarios`
--

INSERT INTO `sites_usuarios` (`id`, `usuario_id`, `dominio_primario`, `dominio_secundario`, `servidor`, `inicio_hospedagem`, `fim_hospedagem`, `inicio_dominio`, `fim_dominio`, `criado_em`) VALUES
(1, 4, 'smartsoftsoluttions.store', 'smartsoftsoluttions.com.br', 'HOSTGATOR', '2025-07-11', '2026-07-10', '2025-07-11', '2026-07-10', '2025-07-15 07:10:49');

-- --------------------------------------------------------

--
-- Estrutura para tabela `slides_usuarios`
--

CREATE TABLE `slides_usuarios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `legenda` varchar(255) DEFAULT NULL,
  `ordem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `slides_usuarios`
--

INSERT INTO `slides_usuarios` (`id`, `usuario_id`, `imagem`, `legenda`, `ordem`) VALUES
(2, 4, '6877c064c4858_4.png', '', 0),
(4, 5, '68780337071a6_4.png', '', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `emailzoho` varchar(150) DEFAULT NULL,
  `senhazoho` varchar(150) DEFAULT NULL,
  `emailmind7` varchar(150) DEFAULT NULL,
  `senhamind7` varchar(150) DEFAULT NULL,
  `nome_completo` varchar(150) NOT NULL,
  `emailtitan` varchar(300) NOT NULL,
  `senhatitan` varchar(300) NOT NULL,
  `nivel_acesso` enum('admin','usuario','fornecedores') NOT NULL DEFAULT 'usuario',
  `tipo_usuario` enum('admin','usuario','fornecedores') NOT NULL DEFAULT 'usuario',
  `telefone` varchar(20) DEFAULT NULL,
  `cor_raca` enum('Branco','Preto','Pardo','Amarelo','Indígena','Outros') DEFAULT NULL,
  `sexo` enum('Masculino','Feminino','Outro','Prefere não dizer') DEFAULT NULL,
  `deficiencia` enum('Nenhuma','Visual','Auditiva','Física','Intelectual','Múltipla','Outra') DEFAULT 'Nenhuma',
  `nome_fantasia` varchar(255) DEFAULT NULL,
  `razao_social` varchar(255) DEFAULT NULL,
  `cnpj` varchar(20) DEFAULT NULL,
  `inscricao_estadual` varchar(50) DEFAULT NULL,
  `inscricao_municipal` varchar(50) DEFAULT NULL,
  `area_atuacao` enum('Medicamentos','Material medico hospitalar','Equipamento medico hospitalar','Material expediente','Material de limpeza','Material de informatica','Material esportivo','Material odontologico','Equipamentos de instrumentos musicais','Equipamento odontologico','Servico de uniformes','Servicos graficos','Servicos de limpeza','Servicos de locacoes de equipamentos medicos','Servico de manutencao em equipamentos medicos','Servico de manutencao em equipamentos odontologicos','Servicos de alimentacao','Servico de jardinagem','Servicos de manutencao e obras','Servicos medicos','Outros') DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `email_fornecedor` varchar(150) DEFAULT NULL,
  `telefone_fornecedor` varchar(20) DEFAULT NULL,
  `banco` varchar(100) DEFAULT NULL,
  `agencia` varchar(20) DEFAULT NULL,
  `digito_agencia` varchar(5) DEFAULT NULL,
  `conta` varchar(20) DEFAULT NULL,
  `digito_conta` varchar(5) DEFAULT NULL,
  `regime` varchar(100) DEFAULT NULL,
  `comprovante_bancario` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `usuario`, `senha`, `emailzoho`, `senhazoho`, `emailmind7`, `senhamind7`, `nome_completo`, `emailtitan`, `senhatitan`, `nivel_acesso`, `tipo_usuario`, `telefone`, `cor_raca`, `sexo`, `deficiencia`, `nome_fantasia`, `razao_social`, `cnpj`, `inscricao_estadual`, `inscricao_municipal`, `area_atuacao`, `endereco`, `bairro`, `cidade`, `pais`, `email_fornecedor`, `telefone_fornecedor`, `banco`, `agencia`, `digito_agencia`, `conta`, `digito_conta`, `regime`, `comprovante_bancario`) VALUES
(4, '', 'admin@admin.com', '$2y$10$2kebCpzFnLVNbWL.skCyyO61WOBd28kFlOP50dyp/mvg714FRJDz.', '', '', '', '', '', '', '', 'admin', 'admin', NULL, NULL, NULL, 'Nenhuma', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'pedro_weiner', 'pedroweiner.ans@gmail.com', '$2y$10$atK1AZyt1tKX84zYmVe8T.H7bRM2AcWNnyO19bWsJ8sDe7vIW453q', '', '', '', '', 'Marcela Barroso Sores', '', '', 'usuario', 'usuario', '24981325219', 'Branco', 'Masculino', 'Nenhuma', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, '', 'pedroweiner.ans1@gmail.com', '$2y$10$HTJGD4ZqVcikeMziU6qH1OLXYg0ZR1Y71Vusn5OI33s8Mu8RbI.Dq', NULL, NULL, NULL, NULL, '', '', '', 'fornecedores', 'fornecedores', '24981325219', NULL, NULL, 'Nenhuma', ' Smart Soft Solutions', ' Smart Soft Solutions Ltda', '41.893.827/0001-59', '000000001', '0000000000001', 'Medicamentos', 'Rua Bernardo Sayao, 377', 'Governador Portela', 'Miguel Pereira', 'Brasil', NULL, NULL, '0001', '0001', '00001', '00001', '0001', 'MEI', 'comprov_68781cc948c30.pdf'),
(9, '', 'pedroweiner16@gmail.com', '$2y$10$JwtDmdIxCiczMU3z8i5QiuW7DwaDApNuMr.wLnRknqfA9Bokl3Ywi', NULL, NULL, NULL, NULL, 'Pedro', '', '', 'usuario', 'usuario', NULL, NULL, NULL, 'Nenhuma', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `vagas`
--

CREATE TABLE `vagas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `requisitos` text DEFAULT NULL,
  `local` varchar(100) DEFAULT NULL,
  `data_publicacao` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `vagas`
--

INSERT INTO `vagas` (`id`, `titulo`, `descricao`, `requisitos`, `local`, `data_publicacao`) VALUES
(1, '1', '1', '1', '1', '2025-07-23');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `1candidaturas`
--
ALTER TABLE `1candidaturas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vaga_id` (`vaga_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `1licitacao_fornecedor`
--
ALTER TABLE `1licitacao_fornecedor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `licitacao_id` (`licitacao_id`),
  ADD KEY `fornecedor_id` (`fornecedor_id`);

--
-- Índices de tabela `1licitacoes`
--
ALTER TABLE `1licitacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `1vagas`
--
ALTER TABLE `1vagas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `2licitacoes`
--
ALTER TABLE `2licitacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `assinaturas_documentos`
--
ALTER TABLE `assinaturas_documentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documento_id` (`documento_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `candidaturas`
--
ALTER TABLE `candidaturas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `vaga_id` (`vaga_id`);

--
-- Índices de tabela `contatos`
--
ALTER TABLE `contatos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `documentos1`
--
ALTER TABLE `documentos1`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `documentos_gerados`
--
ALTER TABLE `documentos_gerados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `licitacao_documentos`
--
ALTER TABLE `licitacao_documentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `licitacao_id` (`licitacao_id`);

--
-- Índices de tabela `licitacao_empresa`
--
ALTER TABLE `licitacao_empresa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_licitacao_empresa` (`licitacao_id`,`empresa_id`),
  ADD KEY `empresa_id` (`empresa_id`);

--
-- Índices de tabela `licitacao_fornecedor`
--
ALTER TABLE `licitacao_fornecedor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `licitacao_id` (`licitacao_id`),
  ADD KEY `fornecedor_id` (`fornecedor_id`);

--
-- Índices de tabela `licitacoes`
--
ALTER TABLE `licitacoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `licitacoes_documentos_fornecedores`
--
ALTER TABLE `licitacoes_documentos_fornecedores`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `licitacoes_precadastro`
--
ALTER TABLE `licitacoes_precadastro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fornecedor_id` (`fornecedor_id`),
  ADD KEY `licitacao_id` (`licitacao_id`);

--
-- Índices de tabela `lixeira_documentos`
--
ALTER TABLE `lixeira_documentos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `microsoft`
--
ALTER TABLE `microsoft`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `painel_investigativo`
--
ALTER TABLE `painel_investigativo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `planos`
--
ALTER TABLE `planos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `sites_usuarios`
--
ALTER TABLE `sites_usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `slides_usuarios`
--
ALTER TABLE `slides_usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Índices de tabela `vagas`
--
ALTER TABLE `vagas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `1candidaturas`
--
ALTER TABLE `1candidaturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `1licitacao_fornecedor`
--
ALTER TABLE `1licitacao_fornecedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `1licitacoes`
--
ALTER TABLE `1licitacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `1vagas`
--
ALTER TABLE `1vagas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `2licitacoes`
--
ALTER TABLE `2licitacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `assinaturas_documentos`
--
ALTER TABLE `assinaturas_documentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `candidaturas`
--
ALTER TABLE `candidaturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `contatos`
--
ALTER TABLE `contatos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `documentos`
--
ALTER TABLE `documentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `documentos1`
--
ALTER TABLE `documentos1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `documentos_gerados`
--
ALTER TABLE `documentos_gerados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `licitacao_documentos`
--
ALTER TABLE `licitacao_documentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de tabela `licitacao_empresa`
--
ALTER TABLE `licitacao_empresa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `licitacao_fornecedor`
--
ALTER TABLE `licitacao_fornecedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `licitacoes`
--
ALTER TABLE `licitacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `licitacoes_documentos_fornecedores`
--
ALTER TABLE `licitacoes_documentos_fornecedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `licitacoes_precadastro`
--
ALTER TABLE `licitacoes_precadastro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `lixeira_documentos`
--
ALTER TABLE `lixeira_documentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `mensagens_contato`
--
ALTER TABLE `mensagens_contato`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `microsoft`
--
ALTER TABLE `microsoft`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT de tabela `painel_investigativo`
--
ALTER TABLE `painel_investigativo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `planos`
--
ALTER TABLE `planos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sites_usuarios`
--
ALTER TABLE `sites_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `slides_usuarios`
--
ALTER TABLE `slides_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `vagas`
--
ALTER TABLE `vagas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `1candidaturas`
--
ALTER TABLE `1candidaturas`
  ADD CONSTRAINT `1candidaturas_ibfk_1` FOREIGN KEY (`vaga_id`) REFERENCES `1vagas` (`id`),
  ADD CONSTRAINT `1candidaturas_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `1licitacao_fornecedor`
--
ALTER TABLE `1licitacao_fornecedor`
  ADD CONSTRAINT `1licitacao_fornecedor_ibfk_1` FOREIGN KEY (`licitacao_id`) REFERENCES `1licitacoes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `1licitacao_fornecedor_ibfk_2` FOREIGN KEY (`fornecedor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `assinaturas_documentos`
--
ALTER TABLE `assinaturas_documentos`
  ADD CONSTRAINT `assinaturas_documentos_ibfk_1` FOREIGN KEY (`documento_id`) REFERENCES `documentos1` (`id`),
  ADD CONSTRAINT `assinaturas_documentos_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `candidaturas`
--
ALTER TABLE `candidaturas`
  ADD CONSTRAINT `candidaturas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `candidaturas_ibfk_2` FOREIGN KEY (`vaga_id`) REFERENCES `vagas` (`id`);

--
-- Restrições para tabelas `documentos`
--
ALTER TABLE `documentos`
  ADD CONSTRAINT `documentos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `documentos_gerados`
--
ALTER TABLE `documentos_gerados`
  ADD CONSTRAINT `documentos_gerados_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `empresa`
--
ALTER TABLE `empresa`
  ADD CONSTRAINT `empresa_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `licitacao_documentos`
--
ALTER TABLE `licitacao_documentos`
  ADD CONSTRAINT `licitacao_documentos_ibfk_1` FOREIGN KEY (`licitacao_id`) REFERENCES `licitacoes` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `licitacao_empresa`
--
ALTER TABLE `licitacao_empresa`
  ADD CONSTRAINT `licitacao_empresa_ibfk_1` FOREIGN KEY (`licitacao_id`) REFERENCES `licitacoes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `licitacao_empresa_ibfk_2` FOREIGN KEY (`empresa_id`) REFERENCES `empresa` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `licitacao_fornecedor`
--
ALTER TABLE `licitacao_fornecedor`
  ADD CONSTRAINT `licitacao_fornecedor_ibfk_1` FOREIGN KEY (`licitacao_id`) REFERENCES `licitacoes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `licitacao_fornecedor_ibfk_2` FOREIGN KEY (`fornecedor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `licitacoes_precadastro`
--
ALTER TABLE `licitacoes_precadastro`
  ADD CONSTRAINT `licitacoes_precadastro_ibfk_1` FOREIGN KEY (`fornecedor_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `licitacoes_precadastro_ibfk_2` FOREIGN KEY (`licitacao_id`) REFERENCES `licitacoes` (`id`);

--
-- Restrições para tabelas `microsoft`
--
ALTER TABLE `microsoft`
  ADD CONSTRAINT `microsoft_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `painel_investigativo`
--
ALTER TABLE `painel_investigativo`
  ADD CONSTRAINT `painel_investigativo_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `planos`
--
ALTER TABLE `planos`
  ADD CONSTRAINT `planos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `sites_usuarios`
--
ALTER TABLE `sites_usuarios`
  ADD CONSTRAINT `sites_usuarios_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `slides_usuarios`
--
ALTER TABLE `slides_usuarios`
  ADD CONSTRAINT `slides_usuarios_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
