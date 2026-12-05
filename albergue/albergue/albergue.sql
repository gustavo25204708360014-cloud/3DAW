-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05/12/2026 às 21:29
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
-- Banco de dados: `albergue`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `camas`
--

CREATE TABLE `camas` (
  `id_cama` int(11) NOT NULL,
  `id_quarto` int(11) NOT NULL,
  `identificacao` varchar(20) NOT NULL,
  `status` enum('ATIVA','INATIVA') DEFAULT 'ATIVA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `camas`
--

INSERT INTO `camas` (`id_cama`, `id_quarto`, `identificacao`, `status`) VALUES
(1, 1, 'A1-1', 'ATIVA'),
(2, 1, 'A1-2', 'INATIVA'),
(3, 1, 'A1-3', 'ATIVA'),
(4, 1, 'A1-4', 'ATIVA'),
(5, 2, 'A2-1', 'ATIVA'),
(6, 2, 'A2-2', 'ATIVA'),
(7, 2, 'A2-3', 'ATIVA'),
(8, 2, 'A2-4', 'INATIVA'),
(9, 3, 'A3-1', 'ATIVA'),
(10, 3, 'A3-2', 'INATIVA'),
(11, 3, 'A3-3', 'ATIVA'),
(12, 3, 'A3-4', 'ATIVA'),
(21, 5, 'A5-1', 'ATIVA'),
(22, 5, 'A5-2', 'ATIVA'),
(23, 5, 'A5-3', 'ATIVA'),
(24, 5, 'A5-4', 'ATIVA'),
(25, 5, 'A5-5', 'ATIVA'),
(26, 5, 'A5-6', 'ATIVA'),
(27, 5, 'A5-7', 'ATIVA'),
(28, 5, 'A5-8', 'ATIVA'),
(29, 6, 'A6-1', 'ATIVA'),
(30, 6, 'A6-2', 'ATIVA'),
(31, 6, 'A6-3', 'ATIVA'),
(32, 6, 'A6-4', 'ATIVA'),
(33, 6, 'A6-5', 'ATIVA'),
(34, 6, 'A6-6', 'ATIVA'),
(35, 6, 'A6-7', 'ATIVA'),
(36, 6, 'A6-8', 'ATIVA'),
(37, 7, 'A7-1', 'ATIVA'),
(38, 7, 'A7-2', 'ATIVA'),
(39, 7, 'A7-3', 'ATIVA'),
(40, 7, 'A7-4', 'ATIVA'),
(41, 7, 'A7-5', 'ATIVA'),
(42, 7, 'A7-6', 'ATIVA'),
(43, 7, 'A7-7', 'ATIVA'),
(44, 7, 'A7-8', 'ATIVA'),
(45, 7, 'A7-9', 'ATIVA'),
(46, 7, 'A7-10', 'ATIVA'),
(47, 7, 'A7-11', 'ATIVA'),
(48, 7, 'A7-12', 'ATIVA'),
(61, 9, 'A9-1', 'ATIVA'),
(62, 9, 'A9-2', 'ATIVA'),
(63, 9, 'A9-3', 'ATIVA'),
(64, 9, 'A9-4', 'ATIVA'),
(65, 9, 'A9-5', 'ATIVA'),
(66, 9, 'A9-6', 'ATIVA'),
(67, 9, 'A9-7', 'ATIVA'),
(68, 9, 'A9-8', 'ATIVA'),
(69, 9, 'A9-9', 'ATIVA'),
(70, 9, 'A9-10', 'ATIVA'),
(71, 9, 'A9-11', 'ATIVA'),
(72, 9, 'A9-12', 'ATIVA'),
(81, 1, 'Cama 5', 'ATIVA'),
(82, 1, 'Cama 6', 'ATIVA');

-- --------------------------------------------------------

--
-- Estrutura para tabela `caracteristicas_quarto`
--

CREATE TABLE `caracteristicas_quarto` (
  `id_caracteristica` int(11) NOT NULL,
  `id_quarto` int(11) NOT NULL,
  `banheiro` tinyint(1) DEFAULT 0,
  `geladeira` tinyint(1) DEFAULT 0,
  `acessivel` tinyint(1) DEFAULT 0,
  `ar_condicionado` tinyint(1) DEFAULT 0,
  `descricao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `caracteristicas_quarto`
--

INSERT INTO `caracteristicas_quarto` (`id_caracteristica`, `id_quarto`, `banheiro`, `geladeira`, `acessivel`, `ar_condicionado`, `descricao`) VALUES
(1, 1, 0, 0, 1, 0, 'Próximo à área comum.'),
(2, 2, 0, 1, 0, 1, 'Possui espaço para bagagens.'),
(3, 3, 0, 0, 0, 1, 'Próximo à área comum.'),
(5, 5, 1, 0, 0, 1, 'Próximo à área comum.'),
(6, 6, 1, 0, 1, 0, 'Possui espaço para bagagens.'),
(7, 7, 1, 1, 0, 1, 'Próximo à área comum.'),
(9, 9, 1, 0, 0, 1, 'Próximo à área comum.');

-- --------------------------------------------------------

--
-- Estrutura para tabela `enderecos`
--

CREATE TABLE `enderecos` (
  `id_endereco` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `cep` varchar(15) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `cidade` varchar(60) DEFAULT NULL,
  `bairro` varchar(60) DEFAULT NULL,
  `rua` varchar(100) DEFAULT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `complemento` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `enderecos`
--

INSERT INTO `enderecos` (`id_endereco`, `id_usuario`, `cep`, `pais`, `estado`, `cidade`, `bairro`, `rua`, `numero`, `complemento`) VALUES
(1, 1, '20240-010', 'Brasil', 'Rio de Janeiro', 'Rio de Janeiro', 'Santa Teresa', 'Rua do Albergue', '100', 'Administração'),
(2, 2, '20240-020', 'Brasil', 'Rio de Janeiro', 'Rio de Janeiro', 'Centro', 'Rua das Flores', '25', 'Apto 301'),
(3, 3, '22240-030', 'Brasil', 'Rio de Janeiro', 'Rio de Janeiro', 'Laranjeiras', 'Rua Machado', '80', 'Casa'),
(4, 4, '20550-040', 'Brasil', 'Rio de Janeiro', 'Rio de Janeiro', 'Tijuca', 'Rua Uruguai', '150', 'Bloco B');

-- --------------------------------------------------------

--
-- Estrutura para tabela `niveis_usuario`
--

CREATE TABLE `niveis_usuario` (
  `id_nivel` int(11) NOT NULL,
  `nome_nivel` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `niveis_usuario`
--

INSERT INTO `niveis_usuario` (`id_nivel`, `nome_nivel`) VALUES
(1, 'Administrador'),
(2, 'Cliente');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id_pagamento` int(11) NOT NULL,
  `id_reserva` int(11) NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `forma_pagamento` varchar(30) DEFAULT 'CARTAO',
  `status` enum('PENDENTE','APROVADO','RECUSADO','ESTORNADO') DEFAULT 'PENDENTE',
  `codigo_transacao` varchar(100) DEFAULT NULL,
  `data_pagamento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id_pagamento`, `id_reserva`, `valor`, `forma_pagamento`, `status`, `codigo_transacao`, `data_pagamento`) VALUES
(1, 1, 390.00, 'PIX', '', 'DEMO-PIX-0001', '2026-12-01 10:35:00'),
(2, 2, 220.00, 'Itaú', '', NULL, NULL),
(3, 3, 130.00, 'PIX', '', 'DEMO-PIX-0003', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `quartos`
--

CREATE TABLE `quartos` (
  `id_quarto` int(11) NOT NULL,
  `identificacao` varchar(20) NOT NULL,
  `andar` int(11) NOT NULL,
  `descricao` text DEFAULT NULL,
  `valor_diaria` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `quartos`
--

INSERT INTO `quartos` (`id_quarto`, `identificacao`, `andar`, `descricao`, `valor_diaria`) VALUES
(1, 'A1', 1, 'Quarto compartilhado com 4 camas, sem banheiro privativo. Ambiente organizado e confortável.', 65.00),
(2, 'A2', 1, 'Quarto compartilhado com 4 camas, sem banheiro privativo. Ambiente organizado e confortável.', 65.00),
(3, 'A3', 1, 'Quarto compartilhado com 4 camas, sem banheiro privativo. Ambiente organizado e confortável.', 65.00),
(5, 'A5', 1, 'Quarto compartilhado com 8 camas, com banheiro privativo. Ambiente organizado e confortável.', 55.00),
(6, 'A6', 2, 'Quarto compartilhado com 8 camas, com banheiro privativo. Ambiente organizado e confortável.', 55.00),
(7, 'A7', 2, 'Quarto compartilhado com 12 camas, com banheiro privativo. Ambiente organizado e confortável.', 48.00),
(9, 'A9', 2, 'Quarto compartilhado com 12 camas, com banheiro privativo. Ambiente organizado e confortável.', 48.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `reservas`
--

CREATE TABLE `reservas` (
  `id_reserva` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `data_entrada` date NOT NULL,
  `data_saida` date NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `status` enum('PENDENTE','CONFIRMADA','CANCELADA','FINALIZADA') DEFAULT 'PENDENTE',
  `data_reserva` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `reservas`
--

INSERT INTO `reservas` (`id_reserva`, `id_usuario`, `data_entrada`, `data_saida`, `valor_total`, `status`, `data_reserva`) VALUES
(1, 2, '2026-12-10', '2026-12-13', 390.00, 'CONFIRMADA', '2026-12-01 10:30:00'),
(2, 3, '2026-12-15', '2026-12-17', 220.00, 'CONFIRMADA', '2026-12-03 14:20:00'),
(3, 4, '2026-11-10', '2026-11-12', 130.00, 'CANCELADA', '2026-11-01 09:15:00'),
(4, 2, '0003-02-03', '0023-02-13', 475475.00, 'CANCELADA', '2026-12-05 16:26:04'),
(5, 2, '2300-02-23', '2400-11-13', 9564880.00, 'CANCELADA', '2026-12-05 16:29:10'),
(6, 2, '2027-01-01', '2027-01-02', 432.00, 'CONFIRMADA', '2026-12-05 16:33:46');

-- --------------------------------------------------------

--
-- Estrutura para tabela `reserva_camas`
--

CREATE TABLE `reserva_camas` (
  `id_reserva` int(11) NOT NULL,
  `id_cama` int(11) NOT NULL,
  `valor_diaria` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `reserva_camas`
--

INSERT INTO `reserva_camas` (`id_reserva`, `id_cama`, `valor_diaria`) VALUES
(1, 1, 65.00),
(1, 2, 65.00),
(2, 5, 55.00),
(2, 6, 55.00),
(3, 9, 65.00),
(4, 5, 65.00),
(5, 5, 65.00),
(5, 6, 65.00),
(5, 7, 65.00),
(5, 8, 65.00),
(6, 37, 48.00),
(6, 38, 48.00),
(6, 39, 48.00),
(6, 40, 48.00),
(6, 42, 48.00),
(6, 44, 48.00),
(6, 46, 48.00),
(6, 47, 48.00),
(6, 48, 48.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_nivel` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `conta_ativa` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_nivel`, `nome`, `email`, `senha`, `telefone`, `conta_ativa`) VALUES
(1, 1, 'Administrador do Albergue', 'admin@albergue.com', '$2y$12$V.9Mu57/N6kS/d8vavVY7.K2fgYtum.IM6fjSS3wIoIxQOXv.orXW', '(21) 99999-0001', 1),
(2, 2, 'Mariana Souzaaaa', 'mariana@email.com', '$2y$12$V.9Mu57/N6kS/d8vavVY7.K2fgYtum.IM6fjSS3wIoIxQOXv.orXW', '(21) 98888-0002', 1),
(3, 2, 'Rafael Oliveira', 'rafael@email.com', '$2y$12$V.9Mu57/N6kS/d8vavVY7.K2fgYtum.IM6fjSS3wIoIxQOXv.orXW', '(21) 97777-0003', 1),
(4, 2, 'Camila Santos', 'camila@email.com', '$2y$12$V.9Mu57/N6kS/d8vavVY7.K2fgYtum.IM6fjSS3wIoIxQOXv.orXW', '(21) 96666-0004', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `camas`
--
ALTER TABLE `camas`
  ADD PRIMARY KEY (`id_cama`),
  ADD UNIQUE KEY `id_quarto` (`id_quarto`,`identificacao`);

--
-- Índices de tabela `caracteristicas_quarto`
--
ALTER TABLE `caracteristicas_quarto`
  ADD PRIMARY KEY (`id_caracteristica`),
  ADD UNIQUE KEY `id_quarto` (`id_quarto`);

--
-- Índices de tabela `enderecos`
--
ALTER TABLE `enderecos`
  ADD PRIMARY KEY (`id_endereco`),
  ADD UNIQUE KEY `id_usuario` (`id_usuario`);

--
-- Índices de tabela `niveis_usuario`
--
ALTER TABLE `niveis_usuario`
  ADD PRIMARY KEY (`id_nivel`);

--
-- Índices de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id_pagamento`),
  ADD UNIQUE KEY `id_reserva` (`id_reserva`);

--
-- Índices de tabela `quartos`
--
ALTER TABLE `quartos`
  ADD PRIMARY KEY (`id_quarto`),
  ADD UNIQUE KEY `identificacao` (`identificacao`);

--
-- Índices de tabela `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id_reserva`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Índices de tabela `reserva_camas`
--
ALTER TABLE `reserva_camas`
  ADD PRIMARY KEY (`id_reserva`,`id_cama`),
  ADD KEY `id_cama` (`id_cama`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_nivel` (`id_nivel`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `camas`
--
ALTER TABLE `camas`
  MODIFY `id_cama` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT de tabela `caracteristicas_quarto`
--
ALTER TABLE `caracteristicas_quarto`
  MODIFY `id_caracteristica` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `enderecos`
--
ALTER TABLE `enderecos`
  MODIFY `id_endereco` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `niveis_usuario`
--
ALTER TABLE `niveis_usuario`
  MODIFY `id_nivel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id_pagamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `quartos`
--
ALTER TABLE `quartos`
  MODIFY `id_quarto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `camas`
--
ALTER TABLE `camas`
  ADD CONSTRAINT `camas_ibfk_1` FOREIGN KEY (`id_quarto`) REFERENCES `quartos` (`id_quarto`);

--
-- Restrições para tabelas `caracteristicas_quarto`
--
ALTER TABLE `caracteristicas_quarto`
  ADD CONSTRAINT `caracteristicas_quarto_ibfk_1` FOREIGN KEY (`id_quarto`) REFERENCES `quartos` (`id_quarto`);

--
-- Restrições para tabelas `enderecos`
--
ALTER TABLE `enderecos`
  ADD CONSTRAINT `enderecos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Restrições para tabelas `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD CONSTRAINT `pagamentos_ibfk_1` FOREIGN KEY (`id_reserva`) REFERENCES `reservas` (`id_reserva`);

--
-- Restrições para tabelas `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Restrições para tabelas `reserva_camas`
--
ALTER TABLE `reserva_camas`
  ADD CONSTRAINT `reserva_camas_ibfk_1` FOREIGN KEY (`id_reserva`) REFERENCES `reservas` (`id_reserva`),
  ADD CONSTRAINT `reserva_camas_ibfk_2` FOREIGN KEY (`id_cama`) REFERENCES `camas` (`id_cama`);

--
-- Restrições para tabelas `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_nivel`) REFERENCES `niveis_usuario` (`id_nivel`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
