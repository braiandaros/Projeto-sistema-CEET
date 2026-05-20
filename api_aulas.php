<?php
require 'aulas_config.php';
exigir_login();

// 1. Configuração de Cabeçalhos (Headers)
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate'); // Evita que o navegador mostre dados velhos

try {
    // 2. Consulta ao Banco de Dados
    $stmt = $pdo->query('SELECT id, ordem, titulo, eixo, status FROM aulas ORDER BY ordem ASC');
    $aulas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Resposta de Sucesso (HTTP 200)
    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'total' => count($aulas), 
        'dados' => $aulas
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // 4. Resposta de Erro Tratado (HTTP 500)
    // Se o banco cair, a API não "quebra", apenas retorna este JSON elegante de erro.
    http_response_code(500);
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Não foi possível carregar as aulas no momento.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>