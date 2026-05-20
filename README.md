# 🎓 Sistema CEET - Ambiente Virtual de Aprendizagem (AVA)

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Status](https://img.shields.io/badge/Status-Concluído-success?style=for-the-badge)

> **💡 A Origem do Projeto:** Este sistema nasceu de uma necessidade real. Durante as aulas, nós, alunos do **Curso Técnico em Informática do CEET Giuseppe Altoé**, enfrentávamos instabilidades e dificuldades para acessar o portal oficial do aluno. Decidimos transformar esse problema em uma solução prática e desenvolvemos a nossa própria plataforma do zero, utilizando a demanda como o projeto prático da disciplina de Programação Web.

O **Sistema CEET** é uma plataforma de gestão educacional interativa. O objetivo é centralizar o planejamento de aulas, a submissão de trabalhos acadêmicos, a resolução de dúvidas em tempo real e a coleta de feedbacks da turma em um ambiente único, rápido e acessível.

---

## 📸 Capturas de Tela

| Dashboard Principal | Gestão de Aulas |
| :---: | :---: |
| <img src="https://github.com/user-attachments/assets/904ebe15-6c0b-4e9f-bc8c-3a5d7b3cd3c9" width="100%">| <img src="https://github.com/user-attachments/assets/a3467e94-cfe7-4e5d-a6b8-770201274e9b" width="100%"> |

---

## 🚀 Principais Funcionalidades e Módulos

### 📊 1. Dashboard e Métricas
* Painel central com indicadores em tempo real (total de aulas, andamento da disciplina e usuários ativos).
* Barra de progresso dinâmica alimentada pelo status de conclusão do plano de ensino.
* Feeds integrados mostrando os últimos chamados abertos e atualizações de aulas.

### 💬 2. Atendimento em Tempo Real (Chat AJAX)
* Canal direto de comunicação entre Aluno e Professor.
* Atualização assíncrona de mensagens utilizando a `Fetch API` e formato `JSON` (sem recarregar a tela).
* Controle de status do chamado: *Aberto*, *Em Atendimento* e *Encerrado*.
* Contador dinâmico de mensagens não lidas.

### 🎓 3. Portfólio 360º
* Relatório consolidado do aluno, unindo dados de diversas tabelas (`JOINs`).
* Acompanhamento visual de entregas pendentes, trabalhos corrigidos e pontuação total alcançada.

### 📝 4. Gestão de Aulas e Atividades
* **Professores:** Criação de cronograma, publicação de tarefas, atribuição de notas e feedbacks qualitativos.
* **Alunos:** Visualização do plano de ensino e sistema de upload de arquivos para entrega de trabalhos.

### ⚙️ 5. Diferenciais Técnicos e UX/UI
* **Segurança:** Senhas protegidas com `password_hash`, prevenção contra SQL Injection (`PDO Prepared Statements`) e controle multinível (Admin vs. Usuário comum).
* **Tema Dinâmico:** Suporte nativo a *Dark Mode* e *Light Mode*, com a preferência salva no `LocalStorage` do navegador.

---

## 🛠️ Arquitetura e Tecnologias

O projeto foi construído utilizando tecnologias consolidadas no mercado web, seguindo boas práticas de organização:

* **Backend:** PHP puro (Lógica de negócios, manipulação de arquivos e APIs internas).
* **Banco de Dados:** MySQL (Modelagem relacional com chaves estrangeiras para Usuários, Aulas, Atividades e Chat).
* **Frontend:** HTML5 semântico, CSS3 (com utilização de variáveis globais `:root` e Flexbox) e Vanilla JavaScript.

---

## 🚀 Como rodar este projeto localmente (com XAMPP)

Para rodar o sistema na sua máquina, recomendamos o uso do ambiente **XAMPP** (que já inclui o servidor Apache, o PHP e o banco de dados MySQL). Siga o passo a passo:

1. **Inicie os servidores no XAMPP:**
   * Abra o *XAMPP Control Panel*.
   * Clique no botão **Start** nos módulos **Apache** e **MySQL**. Eles devem ficar com o fundo verde.

2. **Baixe o projeto para a pasta correta:**
   * Navegue até a pasta pública do seu XAMPP (geralmente em `C:\xampp\htdocs\`).
   * Abra o terminal dentro dessa pasta e clone o repositório:
     ```bash
     git clone [https://github.com/braiandaros/Projeto-sistema-CEET.git](https://github.com/braiandaros/Projeto-sistema-CEET.git)
     ```
   *(Se preferir, você pode baixar o código como .ZIP aqui no GitHub e extrair a pasta dentro do `htdocs`).*

3. **Configure o Banco de Dados:**
   * Abra o seu navegador e acesse o painel do banco: `http://localhost/phpmyadmin`
   * Na lateral esquerda, clique em **Novo** e crie um banco de dados chamado exatamente: `ceet_sistema`
   * Clique no banco que você acabou de criar, vá na aba **Importar** (na parte superior), selecione o arquivo `ceet_sistema.sql` que está na raiz do projeto e clique em **Executar**.

4. **Conecte a Aplicação (Opcional):**
   * O sistema já vem configurado para o padrão do XAMPP. Caso precise conferir, abra o arquivo `aulas_config.php` e certifique-se de que a conexão está assim: usuário `root` e senha vazia `""`.

5. **Acesse o Sistema! 🎉**
   * Abra o navegador e digite: `http://localhost/ProjetosistemaCEET`
   * Crie uma conta na tela inicial para começar a testar.
