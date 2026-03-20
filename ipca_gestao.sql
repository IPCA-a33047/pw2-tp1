-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20-Mar-2026 às 15:27
-- Versão do servidor: 10.4.28-MariaDB
-- versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ipca_gestao`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id` int(11) NOT NULL,
  `pauta_id` int(11) NOT NULL,
  `aluno_id` int(11) NOT NULL,
  `nota_final` decimal(4,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `cursos`
--

CREATE TABLE `cursos` (
  `Id_cursos` int(11) NOT NULL,
  `Nome` varchar(100) NOT NULL,
  `sigla` varchar(10) NOT NULL,
  `duracao_anos` int(11) DEFAULT 3,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `cursos`
--

INSERT INTO `cursos` (`Id_cursos`, `Nome`, `sigla`, `duracao_anos`, `created_at`) VALUES
(2, 'Desenvolvimento Web e Multimédia', '', 3, '2026-03-06 11:22:02'),
(3, 'Sistemas Eletronicos e Computadores', '', 3, '2026-03-06 11:22:25'),
(4, 'uyjyhr', '', 3, '2026-03-06 11:23:24'),
(5, 'Sistemos Eletronicos e Computadores', '', 3, '2026-03-20 11:24:01');

-- --------------------------------------------------------

--
-- Estrutura da tabela `disciplinas`
--

CREATE TABLE `disciplinas` (
  `Id_disciplina` int(11) NOT NULL,
  `nome_disciplina` varchar(100) DEFAULT NULL,
  `carga_horaria` int(11) NOT NULL,
  `curso_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `disciplinas`
--

INSERT INTO `disciplinas` (`Id_disciplina`, `nome_disciplina`, `carga_horaria`, `curso_id`) VALUES
(1, 'programação web', 0, NULL),
(2, 'matemática', 0, NULL),
(3, 'sistemas operacionais', 0, NULL),
(4, 'é isso', 0, NULL),
(5, 'Eletronica Avançada', 0, NULL),
(6, 'bases de dados', 0, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `fichas_aluno`
--

CREATE TABLE `fichas_aluno` (
  `id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL,
  `morada` varchar(255) DEFAULT NULL,
  `telemovel` varchar(20) DEFAULT NULL,
  `foto_path` varchar(255) DEFAULT NULL,
  `curso_pretendido` int(11) DEFAULT NULL,
  `estado` enum('Rascunho','Submetida','Aprovada','Rejeitada') DEFAULT 'Rascunho',
  `observacoes` text DEFAULT NULL,
  `validado_por` int(11) DEFAULT NULL,
  `data_validacao` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `fichas_aluno`
--

INSERT INTO `fichas_aluno` (`id`, `utilizador_id`, `morada`, `telemovel`, `foto_path`, `curso_pretendido`, `estado`, `observacoes`, `validado_por`, `data_validacao`) VALUES
(1, 3, 'rua de casa', '933666222', 'uploads/foto_3_1774005471.jpeg', 2, 'Aprovada', '', 2, '2026-03-20 11:18:26'),
(2, 4, 'rua de casa', '988555444', 'uploads/foto_4_1774006860.jpg', 3, 'Aprovada', '', 2, '2026-03-20 11:42:04'),
(3, 5, 'rua de casa', '944111000', 'uploads/foto_5_1774006909.jpg', 3, 'Aprovada', '', 2, '2026-03-20 11:42:05');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pautas`
--

CREATE TABLE `pautas` (
  `id` int(11) NOT NULL,
  `disciplina_id` int(11) NOT NULL,
  `ano_letivo` varchar(10) DEFAULT NULL,
  `epoca` enum('Normal','Recurso','Especial') DEFAULT NULL,
  `criado_por` int(11) DEFAULT NULL,
  `data_criacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pautas`
--

INSERT INTO `pautas` (`id`, `disciplina_id`, `ano_letivo`, `epoca`, `criado_por`, `data_criacao`) VALUES
(1, 1, '2025/2026', 'Normal', 2, '2026-03-20 11:21:16');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedidos_matricula`
--

CREATE TABLE `pedidos_matricula` (
  `id` int(11) NOT NULL,
  `aluno_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `ano_letivo` varchar(10) DEFAULT NULL,
  `estado` enum('Pendente','Aprovado','Rejeitado') DEFAULT 'Pendente',
  `observacoes` text DEFAULT NULL,
  `funcionario_id` int(11) DEFAULT NULL,
  `data_decisao` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pedidos_matricula`
--

INSERT INTO `pedidos_matricula` (`id`, `aluno_id`, `curso_id`, `ano_letivo`, `estado`, `observacoes`, `funcionario_id`, `data_decisao`) VALUES
(1, 3, 2, '2025/2026', 'Aprovado', '', 2, '2026-03-20 11:21:26'),
(2, 4, 3, '2025/2026', 'Pendente', NULL, NULL, NULL),
(3, 5, 3, '2025/2026', 'Pendente', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `plano_estudos`
--

CREATE TABLE `plano_estudos` (
  `id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `disciplina_id` int(11) NOT NULL,
  `ano_curricular` int(11) NOT NULL,
  `semestre` int(11) NOT NULL,
  `cursos` int(11) NOT NULL,
  `disciplinas` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `plano_estudos`
--

INSERT INTO `plano_estudos` (`id`, `curso_id`, `disciplina_id`, `ano_curricular`, `semestre`, `cursos`, `disciplinas`) VALUES
(2, 0, 0, 0, 0, 2, 1),
(0, 0, 0, 1, 2, 2, 6),
(3, 0, 0, 0, 0, 3, 3),
(0, 0, 0, 2, 2, 3, 5);

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tipo` enum('admin','aluno') DEFAULT 'aluno',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `curso_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `email`, `password`, `tipo`, `created_at`, `curso_id`) VALUES
(1, 'Administrador', 'admin@ipca.pt', '$2y$10$8Wk6n6Wf9v9eJk8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8e8', 'admin', '2026-03-06 11:56:40', NULL),
(2, 'Rúben', 'rubencouto0411@gmail.com', '$2y$10$.Yjb3b87A.mCm20ZpY8G7.iKOmLcvHCCUlK/HKncli7vFHGdhHgzm', 'admin', '2026-03-06 11:57:55', NULL),
(3, 'Couto', '12345@gmail.com', '$2y$10$nr244neSvL.xyeNH71lYVe7JyIyVWwQrTWiYPJ67X4X.shWFiVaOC', 'aluno', '2026-03-06 11:58:33', 2),
(4, 'Miguel Rodrigues', 'MRodrigues@alunos.ipca.pt', '$2y$10$q9/fuQhqkzPX6js8qtZPuufuSYjEDTbw0ajKItz2t4wgRdDPPIaom', 'aluno', '2026-03-20 11:28:54', NULL),
(5, 'Rodrigo Passos', 'RPassos@alunos.ipca.pt', '$2y$10$OxTOPCdRHmPUzd3lqePsauegoit6xdfbNxAww5QI/rY8FtwhU6f3K', 'aluno', '2026-03-20 11:29:22', NULL),
(6, 'Joaquim Gonçalves', 'JGoncalves@func.ipca.pt', '$2y$10$lGt1kM6.Fq8Pyk.x2WR9lOxQ89hh9bi5MepGFy4PAYId0/WmeoY.6', '', '2026-03-20 11:30:10', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pauta_id` (`pauta_id`),
  ADD KEY `aluno_id` (`aluno_id`);

--
-- Índices para tabela `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`Id_cursos`);

--
-- Índices para tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD PRIMARY KEY (`Id_disciplina`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Índices para tabela `fichas_aluno`
--
ALTER TABLE `fichas_aluno`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`),
  ADD KEY `curso_pretendido` (`curso_pretendido`);

--
-- Índices para tabela `pautas`
--
ALTER TABLE `pautas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `disciplina_id` (`disciplina_id`);

--
-- Índices para tabela `pedidos_matricula`
--
ALTER TABLE `pedidos_matricula`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aluno_id` (`aluno_id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Índices para tabela `plano_estudos`
--
ALTER TABLE `plano_estudos`
  ADD PRIMARY KEY (`cursos`,`disciplinas`,`ano_curricular`,`semestre`),
  ADD KEY `curso_id` (`curso_id`),
  ADD KEY `disciplina_id` (`disciplina_id`),
  ADD KEY `fk_disciplina` (`disciplinas`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_utilizador_curso` (`curso_id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `cursos`
--
ALTER TABLE `cursos`
  MODIFY `Id_cursos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  MODIFY `Id_disciplina` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `fichas_aluno`
--
ALTER TABLE `fichas_aluno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `pautas`
--
ALTER TABLE `pautas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `pedidos_matricula`
--
ALTER TABLE `pedidos_matricula`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`pauta_id`) REFERENCES `pautas` (`id`),
  ADD CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`aluno_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `disciplinas`
--
ALTER TABLE `disciplinas`
  ADD CONSTRAINT `disciplinas_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`Id_cursos`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `fichas_aluno`
--
ALTER TABLE `fichas_aluno`
  ADD CONSTRAINT `fichas_aluno_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`),
  ADD CONSTRAINT `fichas_aluno_ibfk_2` FOREIGN KEY (`curso_pretendido`) REFERENCES `cursos` (`Id_cursos`);

--
-- Limitadores para a tabela `pautas`
--
ALTER TABLE `pautas`
  ADD CONSTRAINT `pautas_ibfk_1` FOREIGN KEY (`disciplina_id`) REFERENCES `disciplinas` (`Id_disciplina`);

--
-- Limitadores para a tabela `pedidos_matricula`
--
ALTER TABLE `pedidos_matricula`
  ADD CONSTRAINT `pedidos_matricula_ibfk_1` FOREIGN KEY (`aluno_id`) REFERENCES `utilizadores` (`id`),
  ADD CONSTRAINT `pedidos_matricula_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`Id_cursos`);

--
-- Limitadores para a tabela `plano_estudos`
--
ALTER TABLE `plano_estudos`
  ADD CONSTRAINT `fk_curso` FOREIGN KEY (`cursos`) REFERENCES `cursos` (`Id_cursos`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_disciplina` FOREIGN KEY (`disciplinas`) REFERENCES `disciplinas` (`Id_disciplina`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD CONSTRAINT `fk_utilizador_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`Id_cursos`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
