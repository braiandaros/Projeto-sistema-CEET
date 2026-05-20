<?php
require 'config.php';
exigir_login();

if (($_SESSION['tipo'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

$termo_busca = $_GET['busca'] ?? '';
$resultados = [];

if ($termo_busca !== '') {
    $sql = "SELECT id, nome, email, tipo, senha FROM usuarios WHERE nome LIKE :busca OR email LIKE :busca ORDER BY nome ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['busca' => "%$termo_busca%"]);
    $resultados = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Usuários - CEET</title>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <script>
        // Verifica se existe um tema guardado. Se não houver, assume o 'dark' como padrão.
        const temaGuardado = localStorage.getItem('temaCEET') || 'dark';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>
    <style>
        /* Estilos da caixinha flutuante de Autocomplete */
        .wrapper-busca {
            position: relative;
            flex: 1;
            min-width: 250px;
        }
        .autocomplete-lista {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #ced4da;
            border-top: none;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
            max-height: 250px;
            overflow-y: auto;
            display: none; /* Escondida por padrão */
        }
        .autocomplete-item {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .autocomplete-item:last-child { border-bottom: none; }
        .autocomplete-item:hover { background-color: #f8f9fa; }
        .autocomplete-item img { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="topo">
            <div>
                <h1>🔍 Consultar Usuários</h1>
                <p>Pesquise por nome ou e-mail no banco de dados.</p>
            </div>
            <div class="acoes">
                <a href="index.php" class="btn btn-cinza">&larr; Voltar ao Painel</a>
            </div>
        </div>

        <div class="box" style="margin-bottom: 20px;">
            <form id="formBusca" method="GET" action="pesquisar.php" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                
                <div class="wrapper-busca">
                    <input type="text" id="campoBusca" name="busca" placeholder="Digite o nome ou e-mail do usuário..." value="<?= e($termo_busca) ?>" autocomplete="off" autofocus style="width: 100%; margin: 0; padding: 12px; border-radius: 8px;">
                    
                    <div id="listaSugestoes" class="autocomplete-lista"></div>
                </div>

                <button type="submit" class="btn-azul" style="margin: 0; padding: 12px 25px;">Pesquisar</button>
            </form>
        </div>

        <?php if ($termo_busca !== ''): ?>
            <h2 style="margin: 20px 0 15px; color: #2c3e50; font-size: 20px;">Resultados para: "<?= e($termo_busca) ?>"</h2>
            
            <div class="tabela-container" style="margin-top: 0;">
                <?php if (count($resultados) > 0): ?>
                    <table style="table-layout: fixed; width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th style="width: 20%;">Nome</th>
                                <th style="width: 25%;">E-mail</th>
                                <th style="width: 15%;">Tipo</th>
                                <th style="width: 35%;">Senha (Hash)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultados as $u): ?>
                            <tr>
                                <td><strong><?= (int) $u['id'] ?></strong></td>
                                <td><?= e($u['nome'] ?? '') ?></td>
                                <td><?= e($u['email'] ?? '') ?></td>
                                <td>
                                    <span class="badge <?= ($u['tipo'] ?? '') === 'admin' ? 'badge-roxo' : 'badge-cinza' ?>">
                                        <?= ucfirst(e($u['tipo'] ?? 'usuario')) ?>
                                    </span>
                                </td>
                                <td style="font-family: monospace; font-size: 13px; color: #666; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= e($u['senha'] ?? '') ?>">
                                    <?= e($u['senha'] ?? '') ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="info" style="text-align: left; margin: 0;">
                        Nenhum usuário encontrado com esse nome ou e-mail.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <script>
        const campoBusca = document.getElementById('campoBusca');
        const listaSugestoes = document.getElementById('listaSugestoes');
        const formBusca = document.getElementById('formBusca');

        // Escuta cada vez que o usuário digita uma tecla
        campoBusca.addEventListener('input', async function() {
            const termo = this.value.trim();

            // Só busca se tiver 2 letras ou mais
            if (termo.length < 2) {
                listaSugestoes.style.display = 'none';
                return;
            }

            try {
                // Chama a nossa nova API
                const resposta = await fetch(`api_busca_usuarios.php?q=${encodeURIComponent(termo)}`);
                const usuarios = await resposta.json();

                // Limpa a lista anterior
                listaSugestoes.innerHTML = '';

                if (usuarios.length > 0) {
                    // Cria as linhas para cada usuário encontrado
                    usuarios.forEach(user => {
                        const div = document.createElement('div');
                        div.className = 'autocomplete-item';
                        
                        // Define foto de perfil padrão caso não tenha
                        let fotoUrl = user.foto && !user.foto.startsWith('http') ? `uploads/${user.foto}` : user.foto;
                        if (!fotoUrl) {
                            fotoUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.nome)}&background=random&color=fff`;
                        }

                        div.innerHTML = `
                            <img src="${fotoUrl}" alt="Foto">
                            <div style="line-height: 1.2;">
                                <strong style="color: #333; font-size: 15px;">${user.nome}</strong><br>
                                <small style="color: #666;">${user.email}</small>
                            </div>
                        `;

                        // Quando clicar no nome da caixinha flutuante, joga o nome pro input e já pesquisa!
                        div.addEventListener('click', function() {
                            campoBusca.value = user.nome;
                            listaSugestoes.style.display = 'none';
                            formBusca.submit(); 
                        });

                        listaSugestoes.appendChild(div);
                    });
                    
                    listaSugestoes.style.display = 'block'; // Mostra a caixinha
                } else {
                    listaSugestoes.innerHTML = '<div style="padding: 10px 15px; color: #888; font-size: 14px;">Nenhum usuário encontrado...</div>';
                    listaSugestoes.style.display = 'block';
                }
            } catch (erro) {
                console.error("Erro ao buscar usuários:", erro);
            }
        });

        // Esconde a caixinha flutuante se clicar fora dela
        document.addEventListener('click', function(e) {
            if (!campoBusca.contains(e.target) && !listaSugestoes.contains(e.target)) {
                listaSugestoes.style.display = 'none';
            }
        });
    </script>
</body>
</html>