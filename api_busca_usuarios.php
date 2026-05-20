<?php
require 'config.php';
exigir_admin(); // Apenas admins podem pesquisar

header('Content-Type: application/json; charset=utf-8');

// Pega o termo digitado (q = query)
$termo = filter_input(INPUT_GET, 'q', FILTER_SANITIZE_STRING) ?? '';

// Só pesquisa se a pessoa digitou pelo menos 2 letras
if (strlen($termo) < 2) {
    echo json_encode([]);
    exit;
}

try {
    // Busca até 5 usuários parecidos com o que foi digitado
    $sql = "SELECT id, nome, email, foto FROM usuarios WHERE nome LIKE :busca OR email LIKE :busca ORDER BY nome ASC LIMIT 5";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['busca' => "%$termo%"]);
    $resultados = $stmt->fetchAll();
    
    echo json_encode($resultados);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['erro' => 'Falha no banco de dados']);
}
?>