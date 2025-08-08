<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
include 'conexao.php';

// Busca pedidos do banco
$pedidos = [];
$sql = "SELECT * FROM pedidos ORDER BY id DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pedidos[] = $row;
    }
}

// Cálculos financeiros
$faturamento_dia = 0;
$total_pedidos_dia = 0;
$faturamento_mes = 0;
$total_pedidos_mes = 0;
$faturamento_semana = 0;
$total_pedidos_semana = 0;

// Estatísticas por pagamento
$pagamentos = [];
$pizza_mais_vendida = [];

foreach ($pedidos as $pedido) {
    $data_pedido = date('Y-m-d', strtotime($pedido['data_pedido']));
    $hoje = date('Y-m-d');
    $mes_atual = date('Y-m');
    $inicio_semana = date('Y-m-d', strtotime('monday this week'));
    $fim_semana = date('Y-m-d', strtotime('sunday this week'));
    
    // Cálculos diários
    if ($data_pedido == $hoje) {
        $faturamento_dia += $pedido['total'];
        $total_pedidos_dia++;
    }
    
    // Cálculos mensais
    if (date('Y-m', strtotime($pedido['data_pedido'])) == $mes_atual) {
        $faturamento_mes += $pedido['total'];
        $total_pedidos_mes++;
    }
    
    // Cálculos semanais
    if ($data_pedido >= $inicio_semana && $data_pedido <= $fim_semana) {
        $faturamento_semana += $pedido['total'];
        $total_pedidos_semana++;
    }
    
    // Estatísticas por pagamento
    $tipo_pag = $pedido['pagamento'];
    if (!isset($pagamentos[$tipo_pag])) {
        $pagamentos[$tipo_pag] = ['total' => 0, 'quantidade' => 0];
    }
    $pagamentos[$tipo_pag]['total'] += $pedido['total'];
    $pagamentos[$tipo_pag]['quantidade']++;
    
    // Análise de pizzas mais vendidas
    $itens = explode("\n", $pedido['itens']);
    foreach ($itens as $item) {
        if (strpos($item, 'Pizza') !== false) {
            preg_match('/Pizza\s+([^(]+)/', $item, $matches);
            if (isset($matches[1])) {
                $pizza = trim($matches[1]);
                if (!isset($pizza_mais_vendida[$pizza])) {
                    $pizza_mais_vendida[$pizza] = 0;
                }
                $pizza_mais_vendida[$pizza]++;
            }
        }
    }
}

// Ordena pizzas por quantidade vendida
arsort($pizza_mais_vendida);
$pizza_mais_vendida = array_slice($pizza_mais_vendida, 0, 5, true);

// Média de vendas por dia do mês
$dias_mes = date('j');
$media_vendas_dia = $total_pedidos_mes > 0 ? $faturamento_mes / $dias_mes : 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Admin - Painel</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/favicon.png" type="image/png">
    <style>
        body { margin: 0; font-family: 'Montserrat', sans-serif; background: #f5f5f5; height: 100vh; }
        .admin-layout { display: flex; min-height: 100vh; }

        /* Override qualquer CSS do style.css */
        .admin-layout * {
            box-sizing: border-box;
        }

        /* SIDEBAR */
        .sidebar { 
            width: 250px; 
            background: #970809; 
            color: #fff; 
            padding: 32px 0; 
            min-height: 100vh; 
            position: fixed; 
            top: 0;
            left: 0;
            overflow-y: auto; 
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        /* Mobile: Sidebar escondida por padrão */
        @media (max-width: 768px) {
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
        }

            .sidebar h2 { text-align: center; margin-bottom: 32px; font-size: 20px; }
            .sidebar-menu { list-style: none; padding: 0; margin: 0; }
            .sidebar-menu li { margin-bottom: 8px; }
            .sidebar-menu a { display: block; color: #fff; text-decoration: none; padding: 12px 24px; transition: background 0.2s; }
            .sidebar-menu a:hover, .sidebar-menu a.active { background: #c71c1c; }

/* CONTEÚDO PRINCIPAL */
.main-content { 
    flex: 1; 
    padding: 32px; 
    margin-left: 250px; 
    min-height: 100vh;
    width: calc(100% - 250px);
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

/* Responsividade para mobile */
@media (max-width: 768px) {
    .mobile-menu-btn {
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
}

/* Responsividade para tablet */
@media (max-width: 1024px) and (min-width: 769px) {
    .sidebar {
        width: 200px;
    }
    
    .main-content {
        margin-left: 200px;
        padding: 24px;
        width: calc(100% - 200px);
    }
    
    .sidebar h2 {
        font-size: 18px;
    }
    
    .sidebar-menu a {
        padding: 10px 16px;
        font-size: 14px;
    }
}

/* Reset completo para content-header */
#pedidos .content-header,
#financeiro .content-header {
    margin: 0 !important;
    padding: 0 !important;
    margin-bottom: 20px !important;
}

#pedidos .content-header h1,
#financeiro .content-header h1 {
    margin: 0 !important;
    padding: 0 !important;
    margin-bottom: 8px !important;
}

#pedidos .content-header p,
#financeiro .content-header p {
    margin: 0 !important;
    padding: 0 !important;
    margin-bottom: 20px !important;
}

/* Reset geral para todas as seções */
.section { 
    display: none; 
    margin: 0 !important;
    padding: 0 !important;
}

.section.active { 
    display: block; 
    margin: 0 !important;
    padding: 0 !important;
}

/* Especificamente para a seção de pedidos */
#pedidos {
    margin: 0 !important;
    padding: 0 !important;
}

#pedidos.active {
    margin: 0 !important;
    padding: 0 !important;
}
        
        /* CARDS - Responsivos */
        .cards-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
            margin-bottom: 32px; 
        }
        
        @media (max-width: 768px) {
            .cards-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 16px;
                margin-bottom: 24px;
            }
        }
        
        @media (max-width: 480px) {
            .cards-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
        }
        
        .card { 
            background: #fff; 
            padding: 20px; 
            border-radius: 12px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
        }
        
        @media (max-width: 768px) {
            .card {
                padding: 16px;
            }
        }
        
        @media (max-width: 480px) {
            .card {
                padding: 12px;
            }
            
            .card h3 {
                font-size: 14px;
                margin-bottom: 8px;
            }
            
            .card .valor {
                font-size: 18px;
            }
        }
        
        .card h3 { color: #970809; margin-top: 0; }
        .card .valor { font-size: 24px; font-weight: bold; color: #333; }
        
        /* TABELAS */
        .tabela { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .tabela th, .tabela td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .tabela th { background: #970809; color: #fff; }
        .tabela tr:last-child td { border-bottom: none; }
        
        .btn-status { 
    padding: 6px 12px; 
    border: none; 
    border-radius: 6px; 
    cursor: pointer; 
    margin-right: 6px; 
    font-size: 12px; 
    font-weight: bold;
}

.status-novo { 
    background: #ffeaea; 
    color: #970809; 
    border: 2px solid #970809;
}

/* Todas as variações para "Em Preparo" */
.status-preparo,
.status-empreparo,
.status-em-preparo { 
    background: #fff3cd; 
    color: #856404; 
    border: 2px solid #ffc107;
}

.status-pronto { 
    background: #cce5ff; 
    color: #004085; 
    border: 2px solid #007bff;
}

.status-entregue { 
    background: #d4edda; 
    color: #155724; 
    border: 2px solid #28a745;
}

.btn-status:hover { 
    opacity: 0.8; 
    transform: translateY(-1px);
}

.btn-excluir { 
    padding: 6px 10px; 
    border: none; 
    border-radius: 6px; 
    cursor: pointer; 
    margin-left: 6px;
    background: #dc3545; 
    color: white; 
    font-size: 14px;
    font-weight: bold;
    transition: all 0.2s ease;
}

.btn-excluir:hover { 
    background: #c82333; 
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(220, 53, 69, 0.3);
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
                <li><a href="#pedidos" class="menu-link active" onclick="showSection('pedidos')">
                    <i class="fas fa-clipboard-list"></i> Pedidos
                </a></li>
                <li><a href="#financeiro" class="menu-link" onclick="showSection('financeiro')">
                    <i class="fas fa-chart-line"></i> Financeiro
                </a></li>
                <li><a href="gerenciar_produtos.php">
                    <i class="fas fa-pizza-slice"></i> Gerenciar Produtos
                </a></li>
                <li><a href="index.php">
                    <i class="fas fa-home"></i> Voltar ao Site
                </a></li>
            </ul>
        </div>
        
        <!-- CONTEÚDO PRINCIPAL -->
        <div class="main-content">
            
            <!-- SEÇÃO PEDIDOS -->
            <div id="pedidos" class="section active">
                <div class="content-header">
                    <h1>Gestão de Pedidos</h1>
                    <p>Gerencie todos os pedidos da pizzaria</p>
                </div>
                <form id="filtro-pedidos" style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center;">
    <label for="data-filtro">Data:</label>
    <input type="date" id="data-filtro" name="data">

    <label for="status-filtro">Status:</label>
    <select id="status-filtro" name="status">
        <option value="">Todos</option>
        <option value="Novo">Novo</option>
        <option value="Em Preparo">Em Preparo</option>
        <option value="Pronto">Pronto</option>
        <option value="Entregue">Entregue</option>
    </select>
    <button type="button" onclick="filtrarPedidos()">Filtrar</button>
</form>
                <div class="table-container">
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Produto</th>
                                <th>Observações</th>
                                <th>Status</th>
                                <th>Valor</th>
                                <th>Entrega</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>
                            <tr>
            <td><strong>#<?= $pedido['id'] ?></strong></td>
            <td><?= htmlspecialchars($pedido['nome']) ?></td>
            <td><?= nl2br(htmlspecialchars($pedido['itens'])) ?></td>
            <td><?= !empty($pedido['observacoes']) ? htmlspecialchars($pedido['observacoes']) : '<em>Sem observações</em>' ?></td>
           
<td>
    <span class="btn-status status-<?= strtolower(str_replace([' ', 'ã', 'ç'], ['', 'a', 'c'], $pedido['status'])) ?>">
        <?= htmlspecialchars($pedido['status']) ?>
    </span>
</td>
            <td><strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong></td>
            <td><?= htmlspecialchars($pedido['tipo_entrega']) ?></td>
            <td>
                <button class="btn-status status-preparo" onclick="alterarStatus(<?= $pedido['id'] ?>, 'Em Preparo')">Em Preparo</button>
                <button class="btn-status status-pronto" onclick="alterarStatus(<?= $pedido['id'] ?>, 'Pronto')">Pronto</button>
                <button class="btn-status status-entregue" onclick="alterarStatus(<?= $pedido['id'] ?>, 'Entregue')">Entregue</button>
                <button class="btn-excluir" onclick="excluirPedido(<?= $pedido['id'] ?>)" title="Excluir Pedido">🗑️</button>
            </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- SEÇÃO FINANCEIRO -->
            <div id="financeiro" class="section">
                <div class="content-header">
                    <h1>Relatório Financeiro</h1>
                    <p>Acompanhe o desempenho financeiro da pizzaria</p>
                </div>
                
                <!-- FILTROS FINANCEIROS -->
                <div class="filtros-financeiro" style="background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin-top: 0; color: #970809; margin-bottom: 16px;">Filtros Avançados</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end;">
                        <div>
                            <label for="periodo-filtro" style="display: block; margin-bottom: 4px; font-weight: 500;">Período:</label>
                            <select id="periodo-filtro" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="hoje">Hoje</option>
                                <option value="semana">Esta Semana</option>
                                <option value="mes" selected>Este Mês</option>
                                <option value="personalizado">Período Personalizado</option>
                            </select>
                        </div>
                        <div id="datas-personalizadas" style="display: none; grid-column: span 2;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                <div>
                                    <label style="display: block; margin-bottom: 4px; font-weight: 500;">Data Início:</label>
                                    <input type="date" id="data-inicio" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 4px; font-weight: 500;">Data Fim:</label>
                                    <input type="date" id="data-fim" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="pagamento-filtro" style="display: block; margin-bottom: 4px; font-weight: 500;">Pagamento:</label>
                            <select id="pagamento-filtro" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Todos</option>
                                <option value="Pix">PIX</option>
                                <option value="Cartão">Cartão</option>
                                <option value="Dinheiro">Dinheiro</option>
                            </select>
                        </div>
                        <div>
                            <label for="status-fin-filtro" style="display: block; margin-bottom: 4px; font-weight: 500;">Status:</label>
                            <select id="status-fin-filtro" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Todos</option>
                                <option value="Novo">Novo</option>
                                <option value="Em Preparo">Em Preparo</option>
                                <option value="Pronto">Pronto</option>
                                <option value="Entregue">Entregue</option>
                            </select>
                        </div>
                        <div>
                            <button onclick="aplicarFiltrosFinanceiro()" style="background: #970809; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 500;">
                                Aplicar Filtros
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="cards-grid">
                    <div class="card">
                        <h3>Faturamento Hoje</h3>
                        <div class="valor" id="fat-hoje">R$ <?= number_format($faturamento_dia, 2, ',', '.') ?></div>
                        <div class="desc">Total vendido hoje</div>
                    </div>
                    <div class="card">
                        <h3>Pedidos Hoje</h3>
                        <div class="valor" id="ped-hoje"><?= $total_pedidos_dia ?></div>
                        <div class="desc">Pedidos realizados</div>
                    </div>
                    <div class="card">
                        <h3>Faturamento Semanal</h3>
                        <div class="valor" id="fat-semana">R$ <?= number_format($faturamento_semana, 2, ',', '.') ?></div>
                        <div class="desc">Total desta semana</div>
                    </div>
                    <div class="card">
                        <h3>Faturamento Mensal</h3>
                        <div class="valor" id="fat-mes">R$ <?= number_format($faturamento_mes, 2, ',', '.') ?></div>
                        <div class="desc">Total do mês atual</div>
                    </div>
                    <div class="card">
                        <h3>Pedidos Mensais</h3>
                        <div class="valor" id="ped-mes"><?= $total_pedidos_mes ?></div>
                        <div class="desc">Pedidos do mês</div>
                    </div>
                    <div class="card">
                        <h3>Média por Dia</h3>
                        <div class="valor" id="media-dia">R$ <?= number_format($media_vendas_dia, 2, ',', '.') ?></div>
                        <div class="desc">Média diária do mês</div>
                    </div>
                </div>
                
                <!-- ESTATÍSTICAS EXTRAS -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 32px;">
                    <!-- Gráfico de Pagamentos -->
                    <div class="card">
                        <h3>Pagamentos Mais Usados</h3>
                        <?php foreach($pagamentos as $tipo => $dados): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding: 8px; background: #f8f9fa; border-radius: 6px;">
                            <span><strong><?= htmlspecialchars($tipo) ?></strong></span>
                            <span>R$ <?= number_format($dados['total'], 2, ',', '.') ?> (<?= $dados['quantidade'] ?>)</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pizzas Mais Vendidas -->
                    <div class="card">
                        <h3>Pizzas Mais Vendidas</h3>
                        <?php foreach($pizza_mais_vendida as $pizza => $qtd): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; padding: 8px; background: #f8f9fa; border-radius: 6px;">
                            <span><strong><?= htmlspecialchars($pizza) ?></strong></span>
                            <span class="badge" style="background: #970809; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;"><?= $qtd ?> vendas</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="table-container">
                    <h2 style="margin-bottom: 20px; color: #4a5568;">Transações Recentes</h2>
                    <table class="tabela" id="tabela-financeiro">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>ID Pedido</th>
                                <th>Cliente</th>
                                <th>Pagamento</th>
                                <th>Status</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>
                            <tr data-data="<?= $pedido['data_pedido'] ?>" data-pagamento="<?= $pedido['pagamento'] ?>" data-status="<?= $pedido['status'] ?>" data-valor="<?= $pedido['total'] ?>">
                                <td><?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></td>
                                <td><strong>#<?= $pedido['id'] ?></strong></td>
                                <td><?= htmlspecialchars($pedido['nome']) ?></td>
                                <td><?= htmlspecialchars($pedido['pagamento']) ?></td>
                                <td>
                                    <span class="btn-status status-<?= strtolower(str_replace([' ', 'ã', 'ç'], ['', 'a', 'c'], $pedido['status'])) ?>">
                                        <?= htmlspecialchars($pedido['status']) ?>
                                    </span>
                                </td>
                                <td><strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>

    <script>
        // Reset forçado no carregamento da página
        document.addEventListener('DOMContentLoaded', function() {
            // Force reset de todas as seções
            document.querySelectorAll('.section').forEach(section => {
                section.style.margin = '0';
                section.style.padding = '0';
            });
            
            // Force reset específico para content-headers
            document.querySelectorAll('.content-header').forEach(header => {
                header.style.margin = '0';
                header.style.padding = '0';
                header.style.marginBottom = '20px';
            });
            
            // Force reset para h1 e p dentro do content-header
            document.querySelectorAll('.content-header h1').forEach(h1 => {
                h1.style.margin = '0';
                h1.style.padding = '0';
                h1.style.marginBottom = '8px';
            });
            
            document.querySelectorAll('.content-header p').forEach(p => {
                p.style.margin = '0';
                p.style.padding = '0';
                p.style.marginBottom = '20px';
            });
        });

        // Funções para menu mobile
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
        
        // Fechar menu mobile ao clicar em um link
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        function showSection(sectionId) {
            // Esconde todas as seções
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
                section.style.marginTop = '0';
                section.style.paddingTop = '0';
            });
            
            // Remove classe ativa dos links
            document.querySelectorAll('.menu-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Mostra a seção selecionada
            const sectionElement = document.getElementById(sectionId);
            sectionElement.classList.add('active');
            sectionElement.style.marginTop = '0';
            sectionElement.style.paddingTop = '0';
            
            // Ativa o link correspondente
            event.target.closest('a').classList.add('active');
            
            // Force reset do content-header
            const contentHeader = sectionElement.querySelector('.content-header');
            if (contentHeader) {
                contentHeader.style.marginTop = '0';
                contentHeader.style.paddingTop = '0';
            }
        }
        
        function alterarStatus(pedidoId, novoStatus) {
    if (confirm('Alterar status do pedido #' + pedidoId + ' para "' + novoStatus + '"?')) {
        fetch('alterar_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: pedidoId, status: novoStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mostra notificação de sucesso
                mostrarNotificacao('Status alterado com sucesso!', 'success');
                
                // Pergunta se quer enviar WhatsApp
                if (data.whatsapp_link && confirm(`Enviar notificação via WhatsApp para ${data.cliente_nome}?`)) {
                    window.open(data.whatsapp_link, '_blank');
                }
                
                // Recarrega a página após um delay
                setTimeout(() => location.reload(), 1500);
            } else {
                mostrarNotificacao('Erro ao alterar status: ' + data.message, 'error');
            }
        })
        .catch(error => {
            mostrarNotificacao('Erro de conexão', 'error');
        });
    }
}

function excluirPedido(pedidoId) {
    if (confirm('Tem certeza que deseja EXCLUIR PERMANENTEMENTE o pedido #' + pedidoId + '?\n\nEsta ação não pode ser desfeita!')) {
        fetch('deletar_pedido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: pedidoId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarNotificacao('Pedido excluído com sucesso!', 'success');
                // Recarrega a página após um delay
                setTimeout(() => location.reload(), 1500);
            } else {
                mostrarNotificacao('Erro ao excluir pedido: ' + data.message, 'error');
            }
        })
        .catch(error => {
            mostrarNotificacao('Erro de conexão', 'error');
        });
    }
}

function mostrarNotificacao(mensagem, tipo) {
    // Cria elemento de notificação
    const notificacao = document.createElement('div');
    notificacao.className = `notificacao ${tipo}`;
    notificacao.innerHTML = mensagem;
    
    // Adiciona estilos
    notificacao.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${tipo === 'success' ? '#d4edda' : '#f8d7da'};
        color: ${tipo === 'success' ? '#155724' : '#721c24'};
        border: 1px solid ${tipo === 'success' ? '#c3e6cb' : '#f5c6cb'};
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    // Adiciona ao body
    document.body.appendChild(notificacao);
    
    // Remove após 3 segundos
    setTimeout(() => {
        notificacao.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notificacao.remove(), 300);
    }, 3000);
}

// Adiciona CSS das animações
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

function filtrarPedidos() {
    const dataFiltro = document.getElementById('data-filtro').value;
    const statusFiltro = document.getElementById('status-filtro').value.toLowerCase();

    document.querySelectorAll('.tabela tbody tr').forEach(tr => {
        const dataTd = tr.querySelector('td:first-child');
        const statusTd = tr.querySelector('td:nth-child(5) .btn-status');

        let mostra = true;

        // Filtro por data
        if (dataFiltro) {
            // Espera que a data esteja no formato dd/mm/yyyy ou yyyy-mm-dd
            const pedidoData = dataTd.textContent.trim();
            let pedidoDataFormatada = pedidoData;
            if (pedidoData.includes('/')) {
                // dd/mm/yyyy hh:mm
                pedidoDataFormatada = pedidoData.split(' ')[0].split('/').reverse().join('-');
            }
            mostra = mostra && (pedidoDataFormatada === dataFiltro);
        }

        // Filtro por status
        if (statusFiltro) {
            mostra = mostra && (statusTd.textContent.trim().toLowerCase() === statusFiltro);
        }

        tr.style.display = mostra ? '' : 'none';
    });
}

// ===== FILTROS FINANCEIROS =====

// Controla a exibição das datas personalizadas
document.getElementById('periodo-filtro').addEventListener('change', function() {
    const datasPersonalizadas = document.getElementById('datas-personalizadas');
    if (this.value === 'personalizado') {
        datasPersonalizadas.style.display = 'block';
        // Define data padrão (último mês)
        const hoje = new Date();
        const umMesAtras = new Date(hoje.getFullYear(), hoje.getMonth() - 1, hoje.getDate());
        document.getElementById('data-inicio').value = umMesAtras.toISOString().split('T')[0];
        document.getElementById('data-fim').value = hoje.toISOString().split('T')[0];
    } else {
        datasPersonalizadas.style.display = 'none';
    }
});

function aplicarFiltrosFinanceiro() {
    const periodo = document.getElementById('periodo-filtro').value;
    const pagamento = document.getElementById('pagamento-filtro').value;
    const status = document.getElementById('status-fin-filtro').value;
    const dataInicio = document.getElementById('data-inicio').value;
    const dataFim = document.getElementById('data-fim').value;
    
    let dataInicioFiltro, dataFimFiltro;
    const agora = new Date();
    
    // Define as datas baseado no período selecionado
    switch(periodo) {
        case 'hoje':
            dataInicioFiltro = new Date(agora.getFullYear(), agora.getMonth(), agora.getDate());
            dataFimFiltro = new Date(agora.getFullYear(), agora.getMonth(), agora.getDate(), 23, 59, 59);
            break;
        case 'semana':
            const inicioSemana = new Date(agora);
            inicioSemana.setDate(agora.getDate() - agora.getDay() + 1); // Segunda-feira
            dataInicioFiltro = new Date(inicioSemana.getFullYear(), inicioSemana.getMonth(), inicioSemana.getDate());
            dataFimFiltro = new Date(agora.getFullYear(), agora.getMonth(), agora.getDate(), 23, 59, 59);
            break;
        case 'mes':
            dataInicioFiltro = new Date(agora.getFullYear(), agora.getMonth(), 1);
            dataFimFiltro = new Date(agora.getFullYear(), agora.getMonth() + 1, 0, 23, 59, 59);
            break;
        case 'personalizado':
            if (dataInicio && dataFim) {
                dataInicioFiltro = new Date(dataInicio);
                dataFimFiltro = new Date(dataFim + 'T23:59:59');
            } else {
                alert('Por favor, selecione as datas de início e fim.');
                return;
            }
            break;
    }
    
    // Filtrar linhas da tabela e calcular estatísticas
    let totalFaturamento = 0;
    let totalPedidos = 0;
    let pedidosVisiveis = 0;
    
    const tabela = document.getElementById('tabela-financeiro');
    const linhas = tabela.querySelectorAll('tbody tr');
    
    linhas.forEach(linha => {
        const dataTexto = linha.getAttribute('data-data');
        const pagamentoLinha = linha.getAttribute('data-pagamento');
        const statusLinha = linha.getAttribute('data-status');
        const valorLinha = parseFloat(linha.getAttribute('data-valor'));
        
        const dataLinha = new Date(dataTexto);
        
        let mostrar = true;
        
        // Filtro por período
        if (dataInicioFiltro && dataFimFiltro) {
            mostrar = mostrar && (dataLinha >= dataInicioFiltro && dataLinha <= dataFimFiltro);
        }
        
        // Filtro por pagamento
        if (pagamento) {
            mostrar = mostrar && (pagamentoLinha === pagamento);
        }
        
        // Filtro por status
        if (status) {
            mostrar = mostrar && (statusLinha === status);
        }
        
        linha.style.display = mostrar ? '' : 'none';
        
        if (mostrar) {
            totalFaturamento += valorLinha;
            totalPedidos++;
            pedidosVisiveis++;
        }
    });
    
    // Atualizar cards com estatísticas filtradas
    atualizarEstatisticasFiltradas(totalFaturamento, totalPedidos, periodo);
    
    // Mostrar resultado do filtro
    mostrarNotificacao(`Filtro aplicado: ${pedidosVisiveis} pedidos encontrados`, 'success');
}

function atualizarEstatisticasFiltradas(faturamento, pedidos, periodo) {
    // Atualiza os valores nos cards baseado no período selecionado
    const formatarMoeda = (valor) => new Intl.NumberFormat('pt-BR', { 
        style: 'currency', 
        currency: 'BRL' 
    }).format(valor);
    
    // Calcula média baseada no período
    let mediaPorDia = 0;
    switch(periodo) {
        case 'hoje':
            mediaPorDia = faturamento;
            break;
        case 'semana':
            mediaPorDia = faturamento / 7;
            break;
        case 'mes':
            const diasMes = new Date().getDate();
            mediaPorDia = faturamento / diasMes;
            break;
        case 'personalizado':
            const inicio = new Date(document.getElementById('data-inicio').value);
            const fim = new Date(document.getElementById('data-fim').value);
            const diffTime = Math.abs(fim - inicio);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            mediaPorDia = faturamento / diffDays;
            break;
    }
    
    // Atualizar os cards dinamicamente
    document.querySelector('#fat-hoje').textContent = formatarMoeda(faturamento);
    document.querySelector('#ped-hoje').textContent = pedidos;
    document.querySelector('#media-dia').textContent = formatarMoeda(mediaPorDia);
    
    // Atualizar títulos dos cards baseado no período
    const tituloMap = {
        'hoje': 'Hoje',
        'semana': 'Esta Semana', 
        'mes': 'Este Mês',
        'personalizado': 'Período Selecionado'
    };
    
    document.querySelector('#fat-hoje').previousElementSibling.textContent = `Faturamento ${tituloMap[periodo]}`;
    document.querySelector('#ped-hoje').previousElementSibling.textContent = `Pedidos ${tituloMap[periodo]}`;
}
        
    </script>
</body>
</html>