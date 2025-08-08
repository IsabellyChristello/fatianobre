<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
include 'conexao.php';

// Processar ações
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['acao'])) {
        switch ($_POST['acao']) {
            case 'adicionar':
                $nome = $_POST['nome'];
                $descricao = $_POST['descricao'];
                $categoria = $_POST['categoria'];
                $preco_p = !empty($_POST['preco_p']) ? $_POST['preco_p'] : NULL;
                $preco_m = !empty($_POST['preco_m']) ? $_POST['preco_m'] : NULL;
                $preco_g = !empty($_POST['preco_g']) ? $_POST['preco_g'] : NULL;
                $preco_unico = !empty($_POST['preco_unico']) ? $_POST['preco_unico'] : NULL;
                $imagem = $_POST['imagem'];
                $ativo = isset($_POST['ativo']) ? 1 : 0;
                
                $sql = "INSERT INTO produtos (nome, descricao, categoria, preco_p, preco_m, preco_g, preco_unico, imagem, ativo) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssddddsi", $nome, $descricao, $categoria, $preco_p, $preco_m, $preco_g, $preco_unico, $imagem, $ativo);
                
                if ($stmt->execute()) {
                    $mensagem = "Produto adicionado com sucesso!";
                } else {
                    $mensagem = "Erro ao adicionar produto: " . $conn->error;
                }
                break;
                
            case 'editar':
                $id = $_POST['id'];
                $nome = $_POST['nome'];
                $descricao = $_POST['descricao'];
                $categoria = $_POST['categoria'];
                $preco_p = !empty($_POST['preco_p']) ? $_POST['preco_p'] : NULL;
                $preco_m = !empty($_POST['preco_m']) ? $_POST['preco_m'] : NULL;
                $preco_g = !empty($_POST['preco_g']) ? $_POST['preco_g'] : NULL;
                $preco_unico = !empty($_POST['preco_unico']) ? $_POST['preco_unico'] : NULL;
                $imagem = $_POST['imagem'];
                $ativo = isset($_POST['ativo']) ? 1 : 0;
                
                $sql = "UPDATE produtos SET nome=?, descricao=?, categoria=?, preco_p=?, preco_m=?, preco_g=?, preco_unico=?, imagem=?, ativo=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssddddsis", $nome, $descricao, $categoria, $preco_p, $preco_m, $preco_g, $preco_unico, $imagem, $ativo, $id);
                
                if ($stmt->execute()) {
                    $mensagem = "Produto atualizado com sucesso!";
                } else {
                    $mensagem = "Erro ao atualizar produto: " . $conn->error;
                }
                break;
                
            case 'excluir':
                $id = $_POST['id'];
                $sql = "DELETE FROM produtos WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $mensagem = "Produto excluído com sucesso!";
                } else {
                    $mensagem = "Erro ao excluir produto: " . $conn->error;
                }
                break;
        }
    }
}

// Buscar produtos
$produtos = [];
$sql = "SELECT * FROM produtos ORDER BY categoria, nome";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $produtos[] = $row;
    }
}

// Buscar produto específico para edição
$produto_editando = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $sql = "SELECT * FROM produtos WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $produto_editando = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos - Admin</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <style>
        /* CSS LIMPO E OTIMIZADO */
        html, body {
            height: 100%;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #f5f5f5;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar { 
            width: 250px; 
            background: #970809; 
            color: #fff; 
            padding: 32px 0; 
            position: fixed; 
            top: 0;
            left: 0;
            bottom: 0;
            right: auto;
            overflow-y: auto; 
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar h2 { 
            text-align: center; 
            margin-bottom: 32px; 
            font-size: 20px; 
        }

        .sidebar-menu { 
            list-style: none; 
            padding: 0; 
            margin: 0; 
        }

        .sidebar-menu li { 
            margin-bottom: 8px; 
        }

        .sidebar-menu a { 
            display: block; 
            color: #fff; 
            text-decoration: none; 
            padding: 12px 24px; 
            text-align: left; 
        }

        .sidebar-menu a:hover, 
        .sidebar-menu a.active { 
            background: #c71c1c; 
        }

        /* CONTEÚDO PRINCIPAL - ESTABILIZADO */
        .main-content { 
            flex: 1; 
            padding: 32px; 
            margin-left: 250px; 
            min-height: 100vh;
            width: calc(100% - 250px);
            position: relative;
        }

        /* Botão do menu mobile */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #970809;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
            
            .main-content {
                margin-left: 0;
                padding: 80px 16px 16px 16px;
                width: 100%;
            }
            
            .sidebar h2 {
                font-size: 18px;
                margin-bottom: 24px;
            }
            
            .sidebar-menu a {
                padding: 16px 24px;
                font-size: 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .precos-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .produtos-table {
                overflow-x: auto;
            }
        }
        
        /* ESTILOS DOS COMPONENTES */
        .content-header {
            margin-bottom: 30px;
        }
        
        .content-header h1 {
            color: #333;
            margin-bottom: 8px;
            font-size: 28px;
        }
        
        .content-header p {
            color: #666;
            margin: 0;
        }
        
        .btn {
            background: #970809;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            font-size: 14px;
        }
        
        .btn:hover {
            background: #970809;
        }
        
        .btn-danger {
            background: #970809;
        }
        
        .btn-danger:hover {
            background: #970809;
        }
        
        .form-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .form-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-full {
            grid-column: 1 / -1;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        
        .form-group textarea {
            height: 80px;
            resize: vertical;
        }
        
        .produtos-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            transform: translateZ(0); /* Força aceleração de hardware */
            backface-visibility: hidden; /* Evita tremor */
        }
        
        .produtos-table h2 {
            padding: 20px;
            margin: 0;
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
            color: #333;
            font-size: 22px;
        }
        
        .produtos-table table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* Largura fixa para evitar tremor */
        }
        
        .produtos-table th,
        .produtos-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }
        
        .produtos-table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
            position: relative;
        }
        
        .produtos-table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
            display: block; /* Remove espaço extra */
        }
        
        .status-ativo {
            color: #28a745;
            font-weight: bold;
        }
        
        .status-inativo {
            color: #dc3545;
            font-weight: bold;
        }
        
        .mensagem {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .precos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        
        /* CHECKBOX CUSTOMIZADO */
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #970809;
            cursor: pointer;
        }
        
        .checkbox-group label {
            font-weight: bold;
            color: #333;
            cursor: pointer;
            margin: 0;
            font-size: 16px;
        }

        /* ANTI-TREMOR - CSS ESTABILIZADOR */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transform-style: preserve-3d;
        }

        .admin-layout,
        .main-content,
        .produtos-table,
        .form-section {
            will-change: auto;
            transform: translateZ(0);
            backface-visibility: hidden;
        }

        /* Remove qualquer transição que possa causar tremor */
        .produtos-table *,
        .form-section *,
        .main-content * {
            transition: none !important;
            animation: none !important;
        }

        /* Mantém apenas a transição do hover do menu */
        .sidebar-menu a {
            transition: background-color 0.2s ease;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Botão Menu Mobile -->
        <button class="mobile-menu-btn" onclick="toggleMobileMenu()">☰</button>
        
        <!-- Overlay para mobile -->
        <div class="sidebar-overlay" onclick="closeMobileMenu()"></div>
        
        <!-- SIDEBAR -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2>Painel Admin</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin.php">
                    Pedidos
                </a></li>
                <li><a href="admin.php#financeiro">
                    Financeiro
                </a></li>
                <li><a href="gerenciar_produtos.php" class="active">
                    Gerenciar Produtos
                </a></li>
                <li><a href="index.php">
                    Voltar ao Site
                </a></li>
            </ul>
        </div>
        
        <!-- CONTEÚDO PRINCIPAL -->
        <div class="main-content">
            <div class="content-header">
                <h1>Gerenciar Produtos</h1>
                <p>Gerencie todos os produtos do cardápio da pizzaria</p>
            </div>
            
            <?php if ($mensagem): ?>
                <div class="mensagem"><?php echo $mensagem; ?></div>
            <?php endif; ?>
            
            <div class="form-section">
                <h2><?php echo $produto_editando ? 'Editar Produto' : 'Adicionar Novo Produto'; ?></h2>
                
                <form method="POST">
                    <input type="hidden" name="acao" value="<?php echo $produto_editando ? 'editar' : 'adicionar'; ?>">
                    <?php if ($produto_editando): ?>
                        <input type="hidden" name="id" value="<?php echo $produto_editando['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nome">Nome do Produto:</label>
                            <input type="text" id="nome" name="nome" required 
                                   value="<?php echo $produto_editando ? htmlspecialchars($produto_editando['nome']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="categoria">Categoria:</label>
                            <select id="categoria" name="categoria" required onchange="togglePrecos()">
                                <option value="">Selecione uma categoria</option>
                                <option value="pizza" <?php echo ($produto_editando && $produto_editando['categoria'] == 'pizza') ? 'selected' : ''; ?>>Pizza</option>
                                <option value="bebida" <?php echo ($produto_editando && $produto_editando['categoria'] == 'bebida') ? 'selected' : ''; ?>>Bebida</option>
                               
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group form-full">
                        <label for="descricao">Descrição:</label>
                        <textarea id="descricao" name="descricao" required><?php echo $produto_editando ? htmlspecialchars($produto_editando['descricao']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="imagem">Nome da Imagem:</label>
                        <input type="text" id="imagem" name="imagem" required 
                               value="<?php echo $produto_editando ? htmlspecialchars($produto_editando['imagem']) : 'pizza.jpg'; ?>">
                    </div>
                    
                    <div id="precos-tamanhos" style="display: <?php echo ($produto_editando && $produto_editando['categoria'] == 'pizza') ? 'block' : 'none'; ?>;">
                        <label>Preços por Tamanho (Pizzas):</label>
                        <div class="precos-grid">
                            <div class="form-group">
                                <label for="preco_p">Preço P:</label>
                                <input type="number" id="preco_p" name="preco_p" step="0.01" min="0" 
                                       value="<?php echo $produto_editando ? $produto_editando['preco_p'] : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="preco_m">Preço M:</label>
                                <input type="number" id="preco_m" name="preco_m" step="0.01" min="0" 
                                       value="<?php echo $produto_editando ? $produto_editando['preco_m'] : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="preco_g">Preço G:</label>
                                <input type="number" id="preco_g" name="preco_g" step="0.01" min="0" 
                                       value="<?php echo $produto_editando ? $produto_editando['preco_g'] : ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div id="preco-unico" style="display: <?php echo ($produto_editando && $produto_editando['categoria'] != 'pizza') ? 'block' : 'none'; ?>;">
                        <div class="form-group">
                            <label for="preco_unico">Preço Único:</label>
                            <input type="number" id="preco_unico" name="preco_unico" step="0.01" min="0" 
                                   value="<?php echo $produto_editando ? $produto_editando['preco_unico'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="ativo" name="ativo" <?php echo (!$produto_editando || $produto_editando['ativo']) ? 'checked' : ''; ?>>
                        <label for="ativo">Produto Ativo</label>
                    </div>
                    
                    <div style="text-align: center;">
                        <button type="submit" class="btn">
                            <?php echo $produto_editando ? 'Atualizar Produto' : 'Adicionar Produto'; ?>
                        </button>
                        <?php if ($produto_editando): ?>
                            <a href="gerenciar_produtos.php" class="btn" style="background: #6c757d;">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <div class="produtos-table">
                <h2>Produtos Cadastrados</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preços</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?php echo $produto['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($produto['nome']); ?></strong><br>
                                    <small><?php echo htmlspecialchars(substr($produto['descricao'], 0, 50)) . '...'; ?></small>
                                </td>
                                <td><?php echo ucfirst($produto['categoria']); ?></td>
                                <td>
                                    <?php if ($produto['categoria'] == 'pizza'): ?>
                                        P: R$ <?php echo number_format($produto['preco_p'], 2, ',', '.'); ?><br>
                                        M: R$ <?php echo number_format($produto['preco_m'], 2, ',', '.'); ?><br>
                                        G: R$ <?php echo number_format($produto['preco_g'], 2, ',', '.'); ?>
                                    <?php else: ?>
                                        R$ <?php echo number_format($produto['preco_unico'], 2, ',', '.'); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="<?php echo $produto['ativo'] ? 'status-ativo' : 'status-inativo'; ?>">
                                        <?php echo $produto['ativo'] ? 'Ativo' : 'Inativo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="gerenciar_produtos.php?editar=<?php echo $produto['id']; ?>" class="btn" style="font-size: 12px;">Editar</a>
                                    
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                        <input type="hidden" name="acao" value="excluir">
                                        <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                                        <button type="submit" class="btn btn-danger" style="font-size: 12px;">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        function togglePrecos() {
            const categoria = document.getElementById('categoria').value;
            const precosTagmanhos = document.getElementById('precos-tamanhos');
            const precoUnico = document.getElementById('preco-unico');
            
            if (categoria === 'pizza') {
                precosTagmanhos.style.display = 'block';
                precoUnico.style.display = 'none';
                
                // Torna campos de tamanho obrigatórios
                document.getElementById('preco_p').required = true;
                document.getElementById('preco_m').required = true;
                document.getElementById('preco_g').required = true;
                document.getElementById('preco_unico').required = false;
            } else {
                precosTagmanhos.style.display = 'none';
                precoUnico.style.display = 'block';
                
                // Torna preço único obrigatório
                document.getElementById('preco_p').required = false;
                document.getElementById('preco_m').required = false;
                document.getElementById('preco_g').required = false;
                document.getElementById('preco_unico').required = true;
            }
        }
        
        // Funções do menu mobile
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
        }
        
        function closeMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        }
        
        // Inicializa a exibição correta ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            togglePrecos();
        });
    </script>
</body>
</html>
