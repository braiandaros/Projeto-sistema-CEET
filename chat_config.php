<?php
// Usamos o seu arquivo de configuração principal
require_once 'aulas_config.php';

// Função para verificar se é admin/professor
function chat_eh_admin(): bool {
    return (($_SESSION['tipo'] ?? '') === 'admin');
}

// Função para registrar que o usuário está online
function chat_atualizar_online(PDO $pdo, int $usuarioId): void {
    try {
        $stmt = $pdo->prepare("INSERT INTO chat_online (usuario_id, ultima_atividade) 
                               VALUES (:usuario_id, NOW()) 
                               ON DUPLICATE KEY UPDATE ultima_atividade = NOW()");
        
        // A CORREÇÃO ESTÁ AQUI: Usando '=>' corretamente para o array do PHP
        $stmt->execute([':usuario_id' => $usuarioId]);
        
    } catch (PDOException $e) {
        // Se der erro ao atualizar presença, ignora silenciosamente para não travar o chat
    }
}
?>