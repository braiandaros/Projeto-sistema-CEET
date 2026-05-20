<?php
require_once 'config.php';

function garantir_tabelas_atividades($pdo) {
    try {
        // Tabela de Atividades (Professor cria)
        $sql_atividades = "CREATE TABLE IF NOT EXISTS atividades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            aula_id INT NULL,
            titulo VARCHAR(180) NOT NULL,
            descricao TEXT NOT NULL,
            data_entrega DATE NULL,
            valor DECIMAL(5,2) DEFAULT 10.00,
            status ENUM('aberta', 'encerrada') DEFAULT 'aberta',
            criado_por INT NOT NULL
        )";
        $pdo->exec($sql_atividades);

        // Tabela de Entregas (Aluno envia)
        $sql_entregas = "CREATE TABLE IF NOT EXISTS entregas_atividades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            atividade_id INT NOT NULL,
            aluno_id INT NOT NULL,
            resposta TEXT NOT NULL,
            link_github VARCHAR(255) NULL,
            arquivo_nome VARCHAR(255) NULL,
            nota DECIMAL(5,2) NULL,
            feedback TEXT NULL,
            status ENUM('entregue', 'corrigida') DEFAULT 'entregue',
            entregue_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            corrigido_em DATETIME NULL,
            FOREIGN KEY (atividade_id) REFERENCES atividades(id) ON DELETE CASCADE,
            FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE
        )";
        $pdo->exec($sql_entregas);

        // Cria a pasta para salvar os arquivos dos alunos, se não existir
        if (!is_dir('uploads/entregas')) {
            // Cria a pasta com permissões de leitura/escrita
            mkdir('uploads/entregas', 0777, true);
            
            // [Melhoria de Segurança] Cria um index.php para bloquear listagem de diretório
            file_put_contents('uploads/entregas/index.php', '<?php exit("Acesso restrito."); ?>');
        }
        
    } catch (PDOException $e) {
        // Se houver erro na criação, interrompe com uma mensagem limpa
        die("Erro de configuração no Banco de Dados: " . $e->getMessage());
    }
}

garantir_tabelas_atividades($pdo);
?>