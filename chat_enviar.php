<?php
require_once 'chat_config.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe os dados do formulário
    $mensagem = trim($_POST['mensagem'] ?? '');
    $conversaId = filter_input(INPUT_POST, 'conversa_id', FILTER_VALIDATE_INT);
    $assunto = trim($_POST['assunto'] ?? 'Atendimento Suporte');
    $remetenteId = (int)($_SESSION['usuario_id'] ?? 0);
    $ehAdmin = chat_eh_admin();

    // Bloqueia envio de mensagem vazia
    if ($mensagem === '') {
        header('Location: chat.php?erro=Digite uma mensagem.');
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Se não houver conversa, o aluno cria uma nova
        if (!$conversaId && !$ehAdmin) {
            $stmt = $pdo->prepare("INSERT INTO chat_conversas (aluno_id, assunto) VALUES (:aluno_id, :assunto)");
            // ATENÇÃO: Aqui usamos '=>' corretamente
            $stmt->execute([
                ':aluno_id' => $remetenteId, 
                ':assunto' => $assunto
            ]);
            $conversaId = $pdo->lastInsertId();
        }

        // Insere a mensagem vinculada à conversa
        if ($conversaId) {
            $stmtMsg = $pdo->prepare("INSERT INTO chat_mensagens (conversa_id, remetente_id, mensagem) VALUES (:conversa_id, :remetente_id, :mensagem)");
            // ATENÇÃO: Aqui também usamos '=>'
            $stmtMsg->execute([
                ':conversa_id' => $conversaId,
                ':remetente_id' => $remetenteId,
                ':mensagem' => $mensagem
            ]);
            
            // Atualiza a data da conversa para subir no Dashboard
            $stmtUpdate = $pdo->prepare("UPDATE chat_conversas SET atualizado_em = NOW() WHERE id = :id");
            $stmtUpdate->execute([':id' => $conversaId]);
        }

        $pdo->commit();
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        // Em caso de erro, você pode redirecionar ou tratar aqui
    }
}

// Volta para o chat passando o ID da conversa para manter a tela aberta
header("Location: chat.php" . ($conversaId ? "?id=$conversaId" : ""));
exit;
?>