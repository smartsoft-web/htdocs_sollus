-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 21/09/2025 às 20:12
-- Versão do servidor: 8.0.43-34
-- Versão do PHP: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `pedrow34_123`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `transparencia`
--

CREATE TABLE `transparencia` (
  `id` int NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descricao` text,
  `arquivo` varchar(255) NOT NULL,
  `data_upload` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `transparencia`
--

INSERT INTO `transparencia` (`id`, `titulo`, `descricao`, `arquivo`, `data_upload`) VALUES
(1, 'Programa de Compliance', '', '1755207515_Programa_de_Compliance_assinado_assinado_assinado.pdf', '2025-08-14 21:38:35'),
(2, 'Regimento de Servico e Aquisicao ISO', '', '1755207563_Regimento_de_Servico_e_Aquisicao_ISO_as_assinado_assinado_assinado.pdf', '2025-08-14 21:39:23'),
(3, 'Plano de cargo e salarios ISO', '', '1755207604_Plano_de_cargo_e_salarios_ISO.__assinado_assinado_assinado.pdf', '2025-08-14 21:40:04'),
(4, 'Programa de Integridade ISO', '', '1755207639_Programa_de_Integridade_ISO.._assinado_assinado_assinado.pdf', '2025-08-14 21:40:39');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `transparencia`
--
ALTER TABLE `transparencia`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `transparencia`
--
ALTER TABLE `transparencia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
