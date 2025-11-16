-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16/11/2025 às 23:20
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
-- Banco de dados: `minha_loja`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `carros`
--

CREATE TABLE `carros` (
  `id` int(11) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `ano` int(11) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `foto_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `carros`
--

INSERT INTO `carros` (`id`, `marca`, `modelo`, `ano`, `preco`, `foto_url`) VALUES
(4, 'Honda ', 'honda fit', 2005, 29000.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNsXzuMBnvTltrWXHgiQhglNa_HqGP6-gFbA&s'),
(5, 'Chevrolet', 'Astra', 2008, 26000.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSzg00DbmLKDrze0ujWGTfluQWjXuz43d9uIg&s'),
(6, 'Honda', 'hornet 500', 2025, 46900.00, 'https://www.honda.com.br/motos/sites/hda/files/2025-06/2024-CB500_HORNET_Location_Photo_055_L.webp'),
(7, 'honda', 'Biz 125', 2025, 19000.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSO7TdTocNfe2N71Pxl22orqyFNNTExZWS6tA&s');

-- --------------------------------------------------------

--
-- Estrutura para tabela `propostas_venda`
--

CREATE TABLE `propostas_venda` (
  `id` int(11) NOT NULL,
  `nome_cliente` varchar(100) NOT NULL,
  `telefone_cliente` varchar(50) NOT NULL,
  `email_cliente` varchar(100) DEFAULT NULL,
  `carro_marca` varchar(100) NOT NULL,
  `carro_modelo` varchar(100) NOT NULL,
  `carro_ano` int(11) NOT NULL,
  `carro_km` int(11) DEFAULT NULL,
  `mensagem` text DEFAULT NULL,
  `data_proposta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `senha_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `senha_hash`) VALUES
(1, 'admin', '$2y$10$3p5vyqp5DLT/tea67C9vs.7rNQA.eiHxx/7S0eAaUSP84IyYzIo.K');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `carros`
--
ALTER TABLE `carros`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `propostas_venda`
--
ALTER TABLE `propostas_venda`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `carros`
--
ALTER TABLE `carros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `propostas_venda`
--
ALTER TABLE `propostas_venda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
