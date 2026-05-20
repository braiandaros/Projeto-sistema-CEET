<?php
require_once 'config.php';
exigir_login(); // Apenas logados podem sugerir

// [Melhoria] Verifica se a requisição veio de um formulário (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // O trim() remove espaços desnecessários
    $problema = trim($_POST['problema'] ?? '');
    $solucao = trim($_POST['solucao'] ?? '');
    $justificativa = trim($_POST['justificativa'] ?? '');
    $prioridade = $_POST['prioridade'] ?? 'media';
    $usuario_id = $_SESSION['usuario_id']; // Vincula a sugestão ao aluno logado

    // [Melhoria] Validação de Segurança (Whitelist de Prioridades)
    $prioridades_permitidas = ['baixa', 'media', 'alta'];
    if (!in_array($prioridade, $prioridades_permitidas)) {
        $prioridade = 'media'; // Volta para o padrão se tentarem burlar o HTML
    }

    if ($problema !== '' && $solucao !== '' && $justificativa !== '') {
        try {
            $sql = "INSERT INTO sugestoes (usuario_id, problema, solucao, justificativa, prioridade) 
                    VALUES (:usuario_id, :problema, :solucao, :justificativa, :prioridade)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario_id' => $usuario_id,
                ':problema' => $problema,
                ':solucao' => $solucao,
                ':justificativa' => $justificativa,
                ':prioridade' => $prioridade
            ]);
        } catch (PDOException $e) {
            // Em caso de falha no banco de dados, o script não quebra a tela
        }
    }

    // Depois do processamento, o sistema volta para a página do fórum
    header('Location: forum.php');
    exit;

} else {
    // [Melhoria] Se o usuário tentar acessar a URL diretamente, volta pro fórum
    header('Location: forum.php');
    exit;
}
?>