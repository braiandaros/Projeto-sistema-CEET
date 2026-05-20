<?php
require 'atividades_config.php';
exigir_admin();

// Verifica se os dados estão vindo de um formulário (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // [Melhoria] Blindagem de tipos: garantindo que IDs sejam inteiros e nota seja decimal
    $entrega_id = filter_input(INPUT_POST, 'entrega_id', FILTER_VALIDATE_INT);
    $atividade_id = filter_input(INPUT_POST, 'atividade_id', FILTER_VALIDATE_INT);
    $nota = isset($_POST['nota']) ? (float)$_POST['nota'] : 0.0;
    $feedback = trim($_POST['feedback'] ?? '');

    // [Melhoria] Se perder o ID por alguma falha, não tenta atualizar o banco
    if (!$entrega_id || !$atividade_id) {
        header("Location: atividades.php");
        exit;
    }

    // Atualiza a tabela [cite: 394-399]
    $sql = "UPDATE entregas_atividades 
            SET status = 'corrigida', nota = :nota, feedback = :feedback, corrigido_em = NOW() 
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nota' => $nota,
        ':feedback' => $feedback,
        ':id' => $entrega_id // [cite: 405]
    ]);

    // Deu tudo certo? Volta para a tela da atividade
    header("Location: atividade_ver.php?id=" . $atividade_id);
    exit;

} else {
    // [Melhoria] Se o usuário tentar acessar o arquivo pela URL, volta pro início
    header("Location: atividades.php");
    exit;
}
?>