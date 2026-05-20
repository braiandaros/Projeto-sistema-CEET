<?php
require 'config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Raio-X do Sistema de Login</h2>";

try {
    // 1. Verifica se a tabela existe e busca os usuários
    $stmt = $pdo->query("SELECT * FROM usuarios");
    $usuarios = $stmt->fetchAll();
    
    if (count($usuarios) === 0) {
        echo "<p style='color:red;'>⚠️ A tabela 'usuarios' existe no banco 'ceet_sistema2', mas está VAZIA! Você precisa fazer o INSERT dos usuários.</p>";
    } else {
        echo "<p style='color:green;'>✅ Tabela encontrada e possui " . count($usuarios) . " usuário(s).</p>";
        
        echo "<h3>Usuários cadastrados:</h3>";
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Nome</th><th>E-mail</th><th>Hash da Senha salva no Banco</th><th>Teste com a senha '123'</th></tr>";
        
        $senha_teste = '123';
        
        foreach ($usuarios as $u) {
            $passou = password_verify($senha_teste, $u['senha']) ? "<span style='color:green;font-weight:bold;'>✅ LOGA COM '123'</span>" : "<span style='color:red;font-weight:bold;'>❌ NÃO LOGA COM '123'</span>";
            
            echo "<tr>";
            echo "<td>{$u['id']}</td>";
            echo "<td>{$u['nome']}</td>";
            echo "<td>{$u['email']}</td>";
            echo "<td><code style='font-size:11px;'>" . htmlspecialchars($u['senha']) . "</code></td>";
            echo "<td>{$passou}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

} catch (PDOException $e) {
    echo "<p style='color:red;'><strong>Erro CRÍTICO de Banco de Dados:</strong><br>" . $e->getMessage() . "</p>";
    echo "<p>Isso geralmente significa que a tabela 'usuarios' não foi criada no banco 'ceet_sistema2'.</p>";
}
?>