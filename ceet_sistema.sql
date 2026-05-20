-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 20/05/2026 às 13:46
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
-- Banco de dados: `ceet_sistema`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `atividades`
--

CREATE TABLE `atividades` (
  `id` int(11) NOT NULL,
  `aula_id` int(11) DEFAULT NULL,
  `titulo` varchar(180) NOT NULL,
  `descricao` text NOT NULL,
  `data_entrega` date DEFAULT NULL,
  `valor` decimal(5,2) DEFAULT 10.00,
  `status` enum('aberta','encerrada') DEFAULT 'aberta',
  `criado_por` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `atividades`
--

INSERT INTO `atividades` (`id`, `aula_id`, `titulo`, `descricao`, `data_entrega`, `valor`, `status`, `criado_por`) VALUES
(1, 4, 'Página de Perfil Pessoal (HTML/CSS)', 'Crie uma página HTML contendo seu nome, foto, resumo profissional e links para redes sociais. Aplique estilização com CSS externo usando Flexbox para organizar o layout.\r\n\r\nO que entregar: Envie o link do repositório no GitHub ou submeta os arquivos compactados em .zip.', '2026-05-18', 15.00, 'aberta', 1),
(2, 5, 'Calculadora Interativa (JavaScript)', 'Desenvolva uma calculadora simples utilizando HTML, CSS e JavaScript. Ela deve realizar as 4 operações matemáticas básicas (soma, subtração, multiplicação e divisão) e tratar o erro de divisão por zero.\r\n\r\nO que entregar: Cole o link do seu projeto rodando ou o link do GitHub.', '2026-05-25', 15.00, 'aberta', 1),
(3, 9, 'Modelagem de Banco de Dados: Blog', 'Crie o Modelo Entidade-Relacionamento (MER) conceitual e lógico para um sistema de Blog. Identifique as tabelas necessárias para Usuários, Posts e Comentários, com seus respectivos relacionamentos e chaves primárias/estrangeiras.\r\n\r\nO que entregar: Envie o diagrama gerado em arquivo .pdf ou imagem (.png/.jpg).', '2026-05-30', 20.00, 'aberta', 1),
(4, 13, 'Sistema de Login Seguro (PHP)', 'Implemente um sistema de autenticação usando PHP e $_SESSION. É obrigatório o uso da função password_hash() para armazenar a senha de forma segura.\r\n\r\nO que entregar: Compacte a pasta do seu código em um arquivo .zip e faça o upload.', '2026-06-05', 25.00, 'aberta', 1),
(5, 17, 'Projeto Prático: CRUD de Tarefas', 'Desenvolva um CRUD completo em PHP integrado ao MySQL para gerenciar tarefas (To-Do List). O usuário deve poder Criar, Ler, Atualizar e Excluir tarefas.\r\n\r\nO que entregar: Envie o link do GitHub do projeto e anexe o arquivo .sql de exportação do seu banco de dados.', '2026-06-15', 25.00, 'aberta', 1),
(6, NULL, 'Modelagem do Banco de Dados', 'Crie o diagrama do banco e o script SQL das tabelas principais.', '2026-05-15', 10.00, 'aberta', 0),
(7, NULL, 'Tela de Login Responsiva', 'Faça a tela de login usando CSS Flexbox.', '2026-05-22', 15.00, 'aberta', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `aulas`
--

CREATE TABLE `aulas` (
  `id` int(11) NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `titulo` varchar(180) NOT NULL,
  `eixo` varchar(120) NOT NULL,
  `status` enum('trabalhada','a_desenvolver') NOT NULL,
  `carga_horaria` int(11) NOT NULL DEFAULT 2,
  `objetivo` text NOT NULL,
  `conteudo` text DEFAULT NULL,
  `atividade_pratica` text DEFAULT NULL,
  `entrega` text DEFAULT NULL,
  `criterio` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `aulas`
--

INSERT INTO `aulas` (`id`, `ordem`, `titulo`, `eixo`, `status`, `carga_horaria`, `objetivo`, `conteudo`, `atividade_pratica`, `entrega`, `criterio`, `criado_em`) VALUES
(2, 1, 'Introdução à Internet e Web', 'Fundamentos', 'trabalhada', 2, 'Compreender a arquitetura cliente-servidor.', 'HTTP, DNS, Navegadores, IP.', 'Pesquisa sobre evolução da web.', 'Resumo em PDF.', 'Clareza e formatação.', '2026-04-27 22:44:19'),
(3, 2, 'HTML5 Básico e Semântica', 'Front-end', 'trabalhada', 2, 'Criar a estrutura básica de uma página.', 'Tags HTML, atributos, estruturação semântica.', 'Criar página sobre um hobby pessoal.', 'Arquivo .html.', 'Uso correto das tags HTML5.', '2026-04-27 22:44:19'),
(4, 3, 'CSS3 Estilização Inicial', 'Front-end', 'trabalhada', 2, 'Aplicar estilos visuais à página HTML.', 'Seletores, cores, fontes, box model.', 'Estilizar a página do hobby criado na aula anterior.', 'Arquivo .css.', 'Design agradável e responsivo.', '2026-04-27 22:44:19'),
(5, 4, 'Layouts com CSS Flexbox', 'Front-end', 'trabalhada', 4, 'Criar layouts flexíveis e modernos.', 'display flex, justify-content, align-items.', 'Recriar o header e menu de um site famoso.', 'Código fonte zipado.', 'Alinhamento e espaçamento corretos.', '2026-04-27 22:44:19'),
(6, 5, 'Lógica com JavaScript', 'Front-end', 'trabalhada', 4, 'Adicionar interatividade e lógica.', 'Variáveis, loops, funções, arrays.', 'Criar uma calculadora simples.', 'Arquivo .js.', 'Cálculos matemáticos corretos.', '2026-04-27 22:44:19'),
(7, 6, 'Manipulação do DOM com JS', 'Front-end', 'trabalhada', 2, 'Alterar a página dinamicamente.', 'getElementById, addEventListener, innerHTML.', 'Fazer um aplicativo de To-Do list (Lista de Tarefas).', 'Projeto HTML+JS.', 'Funcionalidade de adicionar e remover itens.', '2026-04-27 22:44:19'),
(8, 7, 'Introdução ao PHP', 'Back-end', 'trabalhada', 2, 'Entender scripts do lado do servidor.', 'Sintaxe básica, echo, variáveis, arrays, loops.', 'Script de saudação dinâmica conforme o horário.', 'Arquivo .php.', 'Lógica de programação e sintaxe.', '2026-04-27 22:44:19'),
(9, 8, 'Formulários e Métodos GET/POST', 'Back-end', 'trabalhada', 2, 'Receber dados do usuário.', '$_GET, $_POST, action, method.', 'Criar um formulário de contato.', 'Página PHP com formulário.', 'Recebimento e exibição correta dos dados.', '2026-04-27 22:44:19'),
(10, 9, 'Modelagem de Banco de Dados', 'Banco de Dados', 'trabalhada', 4, 'Projetar tabelas relacionais.', 'MER, DER, Tipos de dados, Chaves Primárias.', 'Modelar o banco de dados de um blog.', 'Diagrama em formato de imagem.', 'Relacionamentos e chaves corretas.', '2026-04-27 22:44:19'),
(11, 10, 'SQL Básico (SELECT, INSERT)', 'Banco de Dados', 'trabalhada', 2, 'Manipular dados diretamente no banco.', 'Comandos DML e DDL.', 'Scripts de inserção de categorias e posts.', 'Arquivo .sql.', 'Sintaxe SQL correta.', '2026-04-27 22:44:19'),
(12, 11, 'Conexão PHP e PDO', 'Integração', 'trabalhada', 2, 'Conectar a aplicação web ao banco de dados.', 'PDO, Try/Catch, arquivo config.php.', 'Criar o arquivo de configuração de banco.', 'config.php.', 'Conexão bem sucedida sem erros na tela.', '2026-04-27 22:44:19'),
(13, 12, 'Segurança: Criptografia de Senhas', 'Segurança', 'trabalhada', 2, 'Armazenar senhas com segurança no banco.', 'password_hash, password_verify.', 'Script de registro simulado.', 'Código fonte PHP.', 'Uso correto do algoritmo BCRYPT.', '2026-04-27 22:44:19'),
(14, 13, 'Sessões e Login (Autenticação)', 'Segurança', 'trabalhada', 4, 'Proteger páginas do sistema contra visitantes.', '$_SESSION, session_start(), redirecionamento.', 'Criar tela de login e botão de logout.', 'Projeto de login funcional.', 'Bloqueio efetivo de acesso.', '2026-04-27 22:44:19'),
(15, 14, 'CRUD Completo - Listagem (Read)', 'Integração', 'trabalhada', 2, 'Exibir dados do banco de dados na tela.', 'SELECT, fetchAll, foreach.', 'Página index.php do sistema de usuários.', 'Tabela HTML dinâmica.', 'Exibição de todos os usuários cadastrados.', '2026-04-27 22:44:19'),
(16, 15, 'CRUD Completo - Cadastro (Create)', 'Integração', 'trabalhada', 2, 'Salvar novos registros pelo sistema.', 'INSERT, prepare, execute.', 'Página cadastro.php.', 'Formulário funcional que salva no banco.', 'Inserção sem erros de SQL.', '2026-04-27 22:44:19'),
(17, 16, 'CRUD Completo - Edição (Update)', 'Integração', 'trabalhada', 4, 'Atualizar dados existentes.', 'UPDATE, passagem de ID via $_GET.', 'Página editar.php.', 'Atualização correta das informações.', 'Validação de ID e preenchimento de campos.', '2026-04-27 22:44:19'),
(18, 17, 'CRUD Completo - Exclusão (Delete)', 'Integração', 'trabalhada', 2, 'Remover registros do sistema.', 'DELETE, confirmação com JavaScript.', 'Página excluir.php.', 'Ação de exclusão protegida.', 'Uso da função exigir_admin() antes de apagar.', '2026-04-27 22:44:19'),
(19, 18, 'Upload de Arquivos e Imagens', 'Avançado', 'a_desenvolver', 4, 'Enviar imagens para o servidor web.', '$_FILES, move_uploaded_file, enctype.', 'Adicionar avatar no perfil do usuário.', 'Código fonte com upload.', 'Validação de extensão e salvamento correto.', '2026-04-27 22:44:19'),
(20, 19, 'Criação de APIs e Retorno JSON', 'Avançado', 'a_desenvolver', 2, 'Fornecer dados para outras aplicações consumirem.', 'json_encode, configuração de header HTTP.', 'Página api_aulas.php.', 'Saída no navegador em formato JSON.', 'Formato JSON válido e estrutura correta.', '2026-04-27 22:44:19'),
(21, 20, 'Geração de Relatórios para Impressão', 'Avançado', 'a_desenvolver', 2, 'Criar visões específicas para impressão em papel.', 'window.print, CSS @media print.', 'Relatório de aulas para o coordenador.', 'Página de relatório limpa.', 'Layout sem botões e pronto para PDF.', '2026-04-27 22:44:19'),
(22, 1, 'Introdução ao PHP e Servidores', 'Backend', 'trabalhada', 4, '', NULL, NULL, NULL, NULL, '2026-05-20 11:38:20'),
(23, 2, 'Banco de Dados e MySQL', 'Banco de Dados', 'trabalhada', 4, '', NULL, NULL, NULL, NULL, '2026-05-20 11:38:20'),
(24, 3, 'Integração PHP e PDO', 'Backend', 'trabalhada', 4, '', NULL, NULL, NULL, NULL, '2026-05-20 11:38:20'),
(25, 4, 'Sessões e Segurança', 'Segurança', 'a_desenvolver', 4, '', NULL, NULL, NULL, NULL, '2026-05-20 11:38:20'),
(26, 5, 'Módulo de Chat em Tempo Real', 'Frontend', 'a_desenvolver', 4, '', NULL, NULL, NULL, NULL, '2026-05-20 11:38:20');

-- --------------------------------------------------------

--
-- Estrutura para tabela `chat_conversas`
--

CREATE TABLE `chat_conversas` (
  `id` int(11) NOT NULL,
  `aluno_id` int(11) NOT NULL,
  `professor_id` int(11) DEFAULT NULL,
  `assunto` varchar(180) NOT NULL,
  `status` enum('aberta','em_atendimento','encerrada') DEFAULT 'aberta',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `chat_conversas`
--

INSERT INTO `chat_conversas` (`id`, `aluno_id`, `professor_id`, `assunto`, `status`, `criado_em`, `atualizado_em`) VALUES
(1, 5, 2, 'teste', 'encerrada', '2026-05-18 22:45:11', '2026-05-18 22:55:35'),
(2, 5, 1, 'Erro de PDOException', 'encerrada', '2026-05-17 16:38:20', '2026-05-20 11:38:20'),
(3, 5, 1, 'Dúvida no AJAX do Chat', 'em_atendimento', '2026-05-20 16:28:20', '2026-05-20 11:38:20');

-- --------------------------------------------------------

--
-- Estrutura para tabela `chat_mensagens`
--

CREATE TABLE `chat_mensagens` (
  `id` int(11) NOT NULL,
  `conversa_id` int(11) NOT NULL,
  `remetente_id` int(11) NOT NULL,
  `mensagem` text NOT NULL,
  `lida` tinyint(1) DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `chat_mensagens`
--

INSERT INTO `chat_mensagens` (`id`, `conversa_id`, `remetente_id`, `mensagem`, `lida`, `criado_em`) VALUES
(1, 1, 5, 'testando', 1, '2026-05-18 22:45:11'),
(2, 1, 2, 'gdfgdsfgdfg', 1, '2026-05-18 22:45:33'),
(3, 1, 2, 'dfgdfg', 1, '2026-05-18 22:45:35'),
(4, 1, 2, 'gfggggg', 1, '2026-05-18 22:46:38'),
(5, 1, 2, 'ffffff', 1, '2026-05-18 22:47:23'),
(6, 1, 5, 'dasdasde', 1, '2026-05-18 22:47:33'),
(7, 1, 2, 'novo teste', 1, '2026-05-18 22:49:31'),
(8, 1, 5, 'agora funcionou', 1, '2026-05-18 22:52:10'),
(9, 1, 2, 'ne que funcionou mesmo', 1, '2026-05-18 22:52:19'),
(10, 1, 5, 'e agora', 1, '2026-05-18 22:52:32'),
(11, 1, 5, 'cade voce', 1, '2026-05-18 22:52:45'),
(12, 1, 5, 'CADE NAO REABRIU PORQUE', 1, '2026-05-18 22:52:57'),
(13, 1, 2, 'agora foi', 1, '2026-05-18 22:53:07'),
(14, 1, 2, 'rapaz é genio demais', 1, '2026-05-18 22:53:18'),
(15, 1, 5, 'atoa vc responde rapido ne', 1, '2026-05-18 22:53:29'),
(16, 1, 5, 'quero ver quando aluno tem duvida', 1, '2026-05-18 22:53:43'),
(17, 1, 2, 'blabalbalbalbalalalbalblb', 1, '2026-05-18 22:53:50'),
(18, 2, 5, 'Professor, meu PHP diz \"Base table or view not found\", o que faço?', 1, '2026-05-17 13:00:00'),
(19, 2, 1, 'Verifique se você criou a tabela no phpMyAdmin com o nome exato do erro.', 1, '2026-05-17 13:05:00'),
(20, 2, 5, 'Era isso mesmo! Faltava um S no final. Valeu!', 1, '2026-05-17 13:07:00'),
(21, 3, 5, 'Não entendi direito como o JavaScript puxa o JSON sem recarregar a tela.', 1, '2026-05-20 16:28:20'),
(22, 3, 1, 'Ele usa a função fetch(). É como se o navegador abrisse o arquivo PHP invisivelmente e lesse o resultado.', 0, '2026-05-20 16:36:20');

-- --------------------------------------------------------

--
-- Estrutura para tabela `chat_online`
--

CREATE TABLE `chat_online` (
  `usuario_id` int(11) NOT NULL,
  `ultima_atividade` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `chat_online`
--

INSERT INTO `chat_online` (`usuario_id`, `ultima_atividade`) VALUES
(2, '2026-05-18 23:24:55'),
(5, '2026-05-18 23:24:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `entregas_atividades`
--

CREATE TABLE `entregas_atividades` (
  `id` int(11) NOT NULL,
  `atividade_id` int(11) NOT NULL,
  `aluno_id` int(11) NOT NULL,
  `resposta` text NOT NULL,
  `link_github` varchar(255) DEFAULT NULL,
  `arquivo_nome` varchar(255) DEFAULT NULL,
  `nota` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `status` enum('entregue','corrigida') DEFAULT 'entregue',
  `entregue_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `corrigido_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `entregas_atividades`
--

INSERT INTO `entregas_atividades` (`id`, `atividade_id`, `aluno_id`, `resposta`, `link_github`, `arquivo_nome`, `nota`, `feedback`, `status`, `entregue_em`, `corrigido_em`) VALUES
(1, 5, 5, 'atividade entregue', 'https://portal.ceet.secti.es.gov.br/login/index.php', 'entrega_6a026b91da3ff.pdf', 23.50, 'top aluno user', 'corrigida', '2026-05-11 23:51:45', '2026-05-11 20:52:45'),
(2, 6, 5, 'Professor, segue o link do meu repositório com o script SQL completo.', NULL, NULL, 9.50, 'Excelente estrutura de chaves estrangeiras! Parabéns.', 'corrigida', '2026-05-16 16:38:20', NULL),
(3, 7, 5, 'Fiz o design com o tema escuro igual vimos na aula.', NULL, NULL, NULL, NULL, 'entregue', '2026-05-20 15:38:20', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `sugestoes`
--

CREATE TABLE `sugestoes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `problema` text NOT NULL,
  `solucao` text NOT NULL,
  `justificativa` text NOT NULL,
  `prioridade` enum('baixa','media','alta') DEFAULT 'media',
  `status` enum('aberta','em_analise','respondida') DEFAULT 'aberta',
  `resposta_professor` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `sugestoes`
--

INSERT INTO `sugestoes` (`id`, `usuario_id`, `problema`, `solucao`, `justificativa`, `prioridade`, `status`, `resposta_professor`, `criado_em`) VALUES
(1, 1, 'O painel principal (index.php) mostra a lista de todos os usuários, mas quando o sistema tiver muitas pessoas cadastradas, vai ficar muito difícil encontrar alguém específico apenas rolando a página para baixo.', 'Implementar um sistema de paginação (mostrando 10 usuários por página) no final da tabela.', 'Isso vai melhorar muito a usabilidade (UX) do sistema e também o desempenho do banco de dados, pois não vai precisar carregar centenas de registros de uma vez só na tela.', 'media', 'aberta', NULL, '2026-05-04 22:53:17'),
(2, 1, 'Quando a lista de usuários fica muito grande, é difícil achar alguém.', 'Implementar uma barra de pesquisa no topo da tabela de usuários.', 'Vai poupar muito tempo do administrador na hora de editar senhas esquecidas.', 'alta', 'aberta', NULL, '2026-05-04 23:29:09'),
(3, 1, 'O sistema está muito claro e cansa a vista à noite.', 'Adicionar um botão de Dark Mode (Modo Escuro) no cabeçalho.', 'Melhora a acessibilidade e o conforto visual de quem estuda de madrugada.', 'media', 'aberta', NULL, '2026-05-04 23:29:09'),
(4, 1, 'Se eu excluir uma aula sem querer, perco tudo.', 'Colocar uma confirmação \"Tem certeza que deseja excluir?\" ou uma lixeira temporária.', 'Evita a exclusão acidental de planejamentos inteiros que demoram para ser feitos.', 'alta', 'em_analise', NULL, '2026-05-04 23:29:09'),
(5, 1, 'Não consigo saber quais aulas foram dadas nesta semana.', 'Criar um filtro por data na tela de listagem de aulas.', 'Ajuda o professor a organizar melhor o relatório semanal de atividades.', 'media', 'aberta', NULL, '2026-05-04 23:29:09'),
(6, 1, 'Os relatórios impressos estão gastando muita tinta.', 'Retirar as cores de fundo da tabela quando for gerar o PDF (CSS @media print).', 'Economia de recursos da escola e relatórios mais limpos para leitura.', 'baixa', 'aberta', NULL, '2026-05-04 23:29:09'),
(7, 1, 'A tela de login não avisa quando a senha está errada de forma clara.', 'Colocar uma mensagem vermelha de erro caso o login falhe.', 'Melhora a experiência do usuário (UX) evitando confusão na hora de entrar.', 'media', 'em_analise', NULL, '2026-05-04 23:29:09'),
(8, 1, 'Queria poder anexar meu trabalho prático direto na aula.', 'Criar um botão de upload de arquivo (zip) na tela de visualizar aula.', 'Centraliza as entregas no próprio sistema, sem precisar usar e-mail.', 'baixa', 'aberta', NULL, '2026-05-04 23:29:09'),
(9, 1, 'O texto do objetivo da aula fica desformatado se eu quebrar a linha.', 'Usar a função nl2br() do PHP na hora de exibir o texto.', 'Mantém a formatação que o professor digitou, deixando mais bonito de ler.', 'media', 'aberta', NULL, '2026-05-04 23:29:09'),
(10, 1, 'Se o professor esquecer a senha, ele não consegue recuperar.', 'Criar um fluxo de \"Esqueci minha senha\" enviando um link para o e-mail.', 'Evita que o sistema fique travado se o administrador principal perder o acesso.', 'alta', 'em_analise', NULL, '2026-05-04 23:29:09'),
(11, 1, 'Queria ver uma foto de quem deu a sugestão no fórum.', 'Puxar a foto de perfil do usuário (usando JOIN) e mostrar na listagem do fórum.', 'Deixa a tela do fórum mais humana e interativa, parecida com uma rede social.', 'baixa', 'aberta', '', '2026-05-04 23:29:09'),
(12, 5, 'A tela arde os olhos à noite', 'Adicionar um botão de Modo Escuro / Claro', 'Melhora a usabilidade e a experiência do aluno.', 'media', 'respondida', 'Sugestão fantástica! Já foi implementada na versão atual do sistema.', '2026-05-18 16:38:20');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `criado_em`, `foto`) VALUES
(1, 'Administrador', 'admin@ceet.com', '$2y$10$59wpLJWK3tlvZrVgmQu6uOrvEnNBKXuTE1Ov7jWgUxmXbrbjLrOh6', 'admin', '2026-03-30 22:39:29', NULL),
(2, 'Admin', 'admin@email.com', '$2y$10$59wpLJWK3tlvZrVgmQu6uOrvEnNBKXuTE1Ov7jWgUxmXbrbjLrOh6', 'admin', '2026-03-30 22:39:51', NULL),
(4, 'pastel', 'pastel@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-06 23:40:09', NULL),
(5, 'user', 'user@teste.com', '$2y$10$3cHj6Q2r9D6DUXnaJIiazuDbTedoBdiEM8vBdXx5A4gOtpLpLXty6', 'usuario', '2026-04-06 23:40:53', NULL),
(6, 'Ana Souza', 'ana.souza@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(7, 'Bruno Lima', 'bruno.lima@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(8, 'Carlos Alberto', 'carlos.alberto@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-07 00:34:20', NULL),
(9, 'Daniela Costa', 'daniela.costa@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(10, 'Eduardo Gomes', 'eduardo.gomes@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(11, 'Fernanda Alves', 'fernanda.alves@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(12, 'Gustavo Rocha', 'gustavo.rocha@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(13, 'Helena Dias', 'helena.dias@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(14, 'Igor Mendes', 'igor.mendes@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(15, 'Juliana Castro', 'juliana.castro@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-07 00:34:20', NULL),
(16, 'Lucas Ribeiro', 'lucas.ribeiro@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(17, 'Mariana Silva', 'mariana.silva@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(18, 'Nicolas Pinto', 'nicolas.pinto@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(19, 'Olivia Freitas', 'olivia.freitas@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(20, 'Paulo Martins', 'paulo.martins@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(21, 'Renata Nunes', 'renata.nunes@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(22, 'Samuel Vieira', 'samuel.vieira@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(23, 'Tatiana Moraes', 'tatiana.moraes@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', NULL),
(24, 'Vinicius Barros', 'vinicius.barros@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario', '2026-04-07 00:34:20', '69dede1795baf.jpg'),
(25, 'Beatriz Campos', 'beatriz.campos@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-07 00:34:20', 'https://preview.redd.it/yall-want-some-profile-pictures-v0-f6dsujppx9ze1.jpg?width=736&format=pjpg&auto=webp&s=5b483e69f765c8e3216267ce137e5ce33ade5fa7');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `atividades`
--
ALTER TABLE `atividades`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `aulas`
--
ALTER TABLE `aulas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `chat_conversas`
--
ALTER TABLE `chat_conversas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `chat_mensagens`
--
ALTER TABLE `chat_mensagens`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `chat_online`
--
ALTER TABLE `chat_online`
  ADD PRIMARY KEY (`usuario_id`);

--
-- Índices de tabela `entregas_atividades`
--
ALTER TABLE `entregas_atividades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `atividade_id` (`atividade_id`),
  ADD KEY `aluno_id` (`aluno_id`);

--
-- Índices de tabela `sugestoes`
--
ALTER TABLE `sugestoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `atividades`
--
ALTER TABLE `atividades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `aulas`
--
ALTER TABLE `aulas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `chat_conversas`
--
ALTER TABLE `chat_conversas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `chat_mensagens`
--
ALTER TABLE `chat_mensagens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `entregas_atividades`
--
ALTER TABLE `entregas_atividades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `sugestoes`
--
ALTER TABLE `sugestoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `entregas_atividades`
--
ALTER TABLE `entregas_atividades`
  ADD CONSTRAINT `entregas_atividades_ibfk_1` FOREIGN KEY (`atividade_id`) REFERENCES `atividades` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `entregas_atividades_ibfk_2` FOREIGN KEY (`aluno_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `sugestoes`
--
ALTER TABLE `sugestoes`
  ADD CONSTRAINT `sugestoes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
