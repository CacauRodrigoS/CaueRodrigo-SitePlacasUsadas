-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/11/2025 às 19:33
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
-- Banco de dados: `placasusadas`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cargos`
--

CREATE TABLE `cargos` (
  `CargoID` int(11) NOT NULL,
  `CargoNOME` varchar(50) NOT NULL,
  `CargoDESCRICAO` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `cargos`
--

INSERT INTO `cargos` (`CargoID`, `CargoNOME`, `CargoDESCRICAO`) VALUES
(1, 'Gerente', 'É o dono, ou um dos, da loja.'),
(2, 'Funcionário', 'Realiza as vendas');

-- --------------------------------------------------------

--
-- Estrutura para tabela `placas`
--

CREATE TABLE `placas` (
  `PlacaID` int(11) NOT NULL,
  `PlacaNOME` varchar(30) NOT NULL,
  `PlacaDESCRICAO` text DEFAULT NULL,
  `PlacaPRECO` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `placas`
--

INSERT INTO `placas` (`PlacaID`, `PlacaNOME`, `PlacaDESCRICAO`, `PlacaPRECO`) VALUES
(1, 'RTX 5090', 'Placa High-End muito forte para rodar de tudo!', 11999.00),
(2, 'RTX 5070', 'Placa muito forte pra rodar de tudo! ', 2499.00),
(3, 'RTX 4070', 'Muito boa placa pra rodar bastante coisa!', 2299.00),
(4, 'RX6600', 'Muito boa placa pra rodar bastante coisa, mas não tudo!', 849.00),
(5, 'RX590', 'Placa de entrada muito bacana!', 449.00),
(6, 'GEFORCE 1030', 'Placa de entrada pra dar vídeo (não é boa para jogos!)', 129.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `UsuarioID` int(11) NOT NULL,
  `UsuarioNOME` varchar(50) NOT NULL,
  `UsuarioEMAIL` varchar(50) NOT NULL,
  `UsuarioDATA` date NOT NULL,
  `UsuarioFONE` varchar(15) NOT NULL,
  `UsuarioSENHA` varchar(32) NOT NULL,
  `UsuarioCARGO` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`UsuarioID`, `UsuarioNOME`, `UsuarioEMAIL`, `UsuarioDATA`, `UsuarioFONE`, `UsuarioSENHA`, `UsuarioCARGO`) VALUES
(1, 'admin', 'admin@gmail.com', '2000-01-01', '(00) 00000-0000', '342c44e4dfcc87244cc2f8b62f46f62b', 1),
(2, 'Cauê Rodrigo', 'cauerodrigo@gmail.com', '2005-07-12', '(41) 99998-8888', '70b4269b412a8af42b1f7b0d26eceff2', 2),
(3, 'Letícia Vitória', 'leticiamomoi@gmail.com', '2006-10-06', '(96) 12345-6789', 'a5cf05dd02a7288a031b37f976490861', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas`
--

CREATE TABLE `vendas` (
  `VendaID` int(11) NOT NULL,
  `VendaClienteNOME` varchar(50) NOT NULL,
  `VendaClienteEMAIL` varchar(50) NOT NULL,
  `VendaClienteFONE` varchar(15) NOT NULL,
  `VendaPlacaID` int(11) NOT NULL,
  `VendaSTATUS` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `vendas`
--

INSERT INTO `vendas` (`VendaID`, `VendaClienteNOME`, `VendaClienteEMAIL`, `VendaClienteFONE`, `VendaPlacaID`, `VendaSTATUS`) VALUES
(1, 'Cauê Rodrigo', 'cauerodrigo@gmail.com', '(41) 99998-8888', 4, 3),
(2, 'Antedeguemon', 'antedeguemon@gmail.com', '(55) 55555-5555', 2, 2);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`CargoID`);

--
-- Índices de tabela `placas`
--
ALTER TABLE `placas`
  ADD PRIMARY KEY (`PlacaID`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`UsuarioID`),
  ADD KEY `UsuarioCARGO` (`UsuarioCARGO`);

--
-- Índices de tabela `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`VendaID`),
  ADD KEY `VendaPlacaID` (`VendaPlacaID`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cargos`
--
ALTER TABLE `cargos`
  MODIFY `CargoID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `placas`
--
ALTER TABLE `placas`
  MODIFY `PlacaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `UsuarioID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `VendaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`UsuarioCARGO`) REFERENCES `cargos` (`CargoID`);

--
-- Restrições para tabelas `vendas`
--
ALTER TABLE `vendas`
  ADD CONSTRAINT `vendas_ibfk_1` FOREIGN KEY (`VendaPlacaID`) REFERENCES `placas` (`PlacaID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
