<?php
require_once 'config.php';

// Segurança primária: apenas o professor/admin pode acessar este script
exigir_admin(); 

// Verifica se os dados vieram do formulário corretamente via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // [Melhoria] Blindagem de Tipos
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? 'aberta';
    $resposta_professor = trim($_POST['resposta_professor'] ?? '');

    // Se perdeu o ID por falha na internet ou manipulação, aborta a ação
    if (!$id) {
        header('Location: forum.php');
        exit;
    }

    // [Melhoria] Validação de Segurança (Whitelist de Status)
    // Impede que usuários mal-intencionados injetem status que não existem no sistema
    $status_permitidos = ['aberta', 'em_analise', 'respondida'];
    if (!in_array($status, $status_permitidos)) {
        $status = 'aberta'; // Volta para o padrão se tentarem burlar
    }

    try {
        // Atualiza a sugestão no banco de dados
        $sql = "UPDATE sugestoes SET status = :status, resposta_professor = :resposta WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':status' => $status,
            ':resposta' => $resposta_professor,
            ':id' => $id
        ]);
    } catch (PDOException $e) {
        // Se houver erro no banco de dados, o script não quebra a tela, apenas segue para o redirecionamento
    }

    // Redireciona de volta para a tela do fórum
    header('Location: forum.php');
    exit;

} else {
    // [Melhoria] Bloqueio de curiosos: Se acessar direto pela URL, volta pro fórum silenciosamente
    header('Location: forum.php');
    exit;
}
?>