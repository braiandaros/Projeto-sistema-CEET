<?php
require_once 'chat_config.php';
exigir_login();

$acao = $_GET['acao'] ?? '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuarioId = (int)($_SESSION['usuario_id'] ?? 0);

if ($id && $acao) {
    try {
        if ($acao === 'assumir') {
            // Verifica se é admin antes de deixar assumir
            if (!chat_eh_admin()) {
                header("Location: index.php");
                exit;
            }
            $stmt = $pdo->prepare("UPDATE chat_conversas SET professor_id = :prof_id, status = 'em_atendimento' WHERE id = :id");
            // CORREÇÃO: Utilizando a setinha '=>' corretamente
            $stmt->execute([
                ':prof_id' => $usuarioId, 
                ':id' => $id
            ]);
        } 
        elseif ($acao === 'encerrar') {
            if (!chat_eh_admin()) {
                header("Location: index.php");
                exit;
            }
            $stmt = $pdo->prepare("UPDATE chat_conversas SET status = 'encerrada' WHERE id = :id");
            $stmt->execute([
                ':id' => $id
            ]);
        } 
        elseif ($acao === 'reabrir') {
            $stmt = $pdo->prepare("UPDATE chat_conversas SET status = 'aberta' WHERE id = :id");
            $stmt->execute([
                ':id' => $id
            ]);
        }
    } catch (PDOException $e) {
        // Ignora silenciosamente erros de banco aqui
    }
}

// Volta para a tela do chat aberto
header("Location: chat.php?id=" . $id);
exit;
?>