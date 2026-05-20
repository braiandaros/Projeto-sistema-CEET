<?php
// Inicia o buffer de saída para evitar vazamento de erros
ob_start();

require_once 'chat_config.php';
exigir_login();

// Limpa qualquer sujeira, espaços ou avisos (Warnings) do PHP que quebram o JSON
ob_clean();
header('Content-Type: application/json; charset=utf-8');

$conversaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuarioId = (int)($_SESSION['usuario_id'] ?? 0);

if (!$conversaId) {
    echo json_encode(['sucesso' => false, 'erro' => 'ID da conversa não informado.']);
    exit;
}

try {
    // 1. Marca as mensagens da outra pessoa como lidas
    $stmtLida = $pdo->prepare("UPDATE chat_mensagens SET lida = 1 WHERE conversa_id = :cid AND remetente_id != :uid");
    $stmtLida->execute([':cid' => $conversaId, ':uid' => $usuarioId]);

    // 2. Busca o histórico de mensagens dessa conversa
    $stmt = $pdo->prepare("
        SELECT m.*, u.nome AS nome_remetente 
        FROM chat_mensagens m
        INNER JOIN usuarios u ON u.id = m.remetente_id
        WHERE m.conversa_id = :conversa_id
        ORDER BY m.criado_em ASC, m.id ASC
    ");
    $stmt->execute([':conversa_id' => $conversaId]);
    $mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Devolve o JSON limpo
    echo json_encode(['sucesso' => true, 'mensagens' => $mensagens], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // Se der erro no banco, devolve o erro em JSON para não travar o JS
    echo json_encode(['sucesso' => false, 'erro' => 'Erro BD: ' . $e->getMessage()]);
}
exit;
?>