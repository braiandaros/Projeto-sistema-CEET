<?php
require_once 'config.php';

function garantir_tabela_aulas($pdo) {
    try {
        // Cria a tabela com todos os campos solicitados no planejamento
        $sql = "CREATE TABLE IF NOT EXISTS aulas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ordem INT NOT NULL DEFAULT 0,
            titulo VARCHAR(180) NOT NULL,
            eixo VARCHAR(120) NOT NULL,
            status ENUM('trabalhada', 'a_desenvolver') NOT NULL,
            carga_horaria INT NOT NULL DEFAULT 2,
            objetivo TEXT NOT NULL,
            conteudo TEXT NULL,
            atividade_pratica TEXT NULL,
            entrega TEXT NULL,
            criterio TEXT NULL,
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        
    } catch (PDOException $e) {
        // Interrompe a execução com uma mensagem clara caso o banco falhe
        die("Erro de configuração no Banco de Dados (Módulo Aulas): " . $e->getMessage());
    }
}

garantir_tabela_aulas($pdo);
?>