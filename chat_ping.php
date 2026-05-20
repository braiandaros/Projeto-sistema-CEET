<?php
require_once 'chat_config.php';
exigir_login();

// Atualiza a tabela chat_online com a hora atual [cite: 313, 314]
chat_atualizar_online($pdo, (int)$_SESSION['usuario_id']);

echo json_encode(['status' => 'online']);
?>