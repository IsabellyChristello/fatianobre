<?php
session_start();
include 'conexao.php';

// Exemplo: usando telefone do cliente salvo na sessão após login/pedido
$telefone = $_SESSION['cliente_telefone'] ?? '';

if (!$telefone) {
    echo "<p style='text-align:center;margin-top:40px;'>Você precisa estar logado ou informar seu telefone para ver seus pedidos.</p>";
    exit;
}

$sql = "SELECT * FROM pedidos WHERE telefone = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $telefone);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Pedidos - Pizzaria Fatia Nobre</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" href="img/favicon.png" type="image/png">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body { 
            font-family: 'Montserrat', sans-serif; 
            background: #f5f5f5;
            min-height: 100vh;
            color: #333;
        }
        
        /* HEADER */
        .header {
            background: linear-gradient(135deg, #970809 0%, #970809 100%);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 20px 0;
            margin-bottom: 40px;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo img {
            width: 50px;
            height: 50px;
            border-radius: 12px;
        }
        
        .logo h1 {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }
        
        .nav-link {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            border-color: rgba(255,255,255,0.5);
        }
        
        /* CONTAINER PRINCIPAL */
        .meus-pedidos-container { 
            max-width: 1200px; 
            margin: 0 auto 40px auto; 
            padding: 0 20px;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .page-title h1 {
            color: #970809;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .page-title p {
            color: #666;
            font-size: 18px;
            font-weight: 300;
        }
        
        /* FILTROS */
        .filtros {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .filtros h3 {
            color: #970809;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .filtros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }
        
        .filtro-grupo label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        
        .filtro-grupo select,
        .filtro-grupo input {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        .filtro-grupo select:focus,
        .filtro-grupo input:focus {
            outline: none;
            border-color: #970809;
        }
        
        .btn-filtrar {
            background: #970809;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-filtrar:hover {
            background: #c71c1c;
            transform: translateY(-2px);
        }
        
        /* ESTATÍSTICAS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 32px;
            color: #970809;
            margin-bottom: 10px;
        }
        
        .stat-valor {
            font-size: 28px;
            font-weight: 700;
            color: #970809;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-weight: 500;
        }
        
        /* PEDIDOS - Desktop (Tabela) */
        .pedidos-desktop {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        .tabela { 
            width: 100%; 
            border-collapse: collapse;
            min-width: 700px;
        }
        
        .tabela th, .tabela td { 
            padding: 15px; 
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .tabela th { 
            background: #970809; 
            color: #fff; 
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        .tabela tr:hover {
            background: rgba(151,8,9,0.05);
        }
        
        /* PEDIDOS - Mobile (Cards) */
        .pedidos-mobile {
            display: none;
        }
        
        .pedido-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .pedido-card:hover {
            transform: translateY(-3px);
        }
        
        .pedido-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .pedido-id {
            font-size: 18px;
            font-weight: 700;
            color: #970809;
        }
        
        .pedido-data {
            color: #666;
            font-size: 14px;
        }
        
        .pedido-info {
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .pedido-itens {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .pedido-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
        }
        
        .pedido-valor {
            font-size: 20px;
            font-weight: 700;
            color: #970809;
        }
        
        /* STATUS BADGES */
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-novo { 
            background: linear-gradient(135deg, #ffeaea, #ffcdd2); 
            color: #970809; 
        }
        
        .status-preparo,
        .status-empreparo,
        .status-em-preparo { 
            background: linear-gradient(135deg, #fff3cd, #ffe0b2); 
            color: #856404; 
        }
        
        .status-pronto { 
            background: linear-gradient(135deg, #cce5ff, #bbdefb); 
            color: #004085; 
        }
        
        .status-entregue { 
            background: linear-gradient(135deg, #d4edda, #c8e6c9); 
            color: #155724; 
        }
        
        /* RESPONSIVIDADE */
        @media (max-width: 768px) {
            .header-content {
                padding: 0 15px;
            }
            
            .logo h1 {
                font-size: 20px;
            }
            
            .nav-link {
                padding: 10px 18px;
                font-size: 14px;
            }
            
            .meus-pedidos-container {
                padding: 0 15px;
            }
            
            .page-title h1 {
                font-size: 28px;
            }
            
            .page-title p {
                font-size: 16px;
            }
            
            .filtros,
            .stat-card,
            .pedido-card {
                padding: 20px;
            }
            
            .filtros-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .pedidos-desktop {
                display: none;
            }
            
            .pedidos-mobile {
                display: block;
            }
        }
        
        @media (max-width: 480px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .pedido-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .pedido-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        
        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .empty-state i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }
        
        .empty-state h3 {
            color: #666;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #999;
            margin-bottom: 30px;
        }
        
        .btn-primary {
            background: #970809;
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #c71c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(151,8,9,0.3);
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <img src="img/logo.png" alt="Logo" onerror="this.style.display='none'">
                <h1>Pizzaria Fatia Nobre</h1>
            </div>
            <a href="index.php" class="nav-link">
                <i class="fas fa-home"></i>
                Voltar ao Site
            </a>
        </div>
    </div>

    <div class="meus-pedidos-container">
        <!-- TÍTULO -->
        <div class="page-title">
            <h1><i class="fas fa-receipt"></i> Meus Pedidos</h1>
            <p>Acompanhe todos os seus pedidos em um só lugar</p>
        </div>
        
        <?php 
        $total_pedidos = 0;
        $pedidos_entregues = 0;
        $pedidos_pendentes = 0;
        
        // Primeiro loop para calcular estatísticas
        $result->data_seek(0); // Reset do ponteiro
        while ($pedido = $result->fetch_assoc()) {
            $total_pedidos++;
            if ($pedido['status'] == 'Entregue') {
                $pedidos_entregues++;
            } else {
                $pedidos_pendentes++;
            }
        }
        $result->data_seek(0); // Reset novamente para exibir os pedidos
        ?>
        
        <!-- ESTATÍSTICAS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-valor"><?= $total_pedidos ?></div>
                <div class="stat-label">Total de Pedidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-valor"><?= $pedidos_entregues ?></div>
                <div class="stat-label">Entregues</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-valor"><?= $pedidos_pendentes ?></div>
                <div class="stat-label">Pendentes</div>
            </div>
        </div>
        
        <?php if ($total_pedidos > 0): ?>
        
        <!-- PEDIDOS - DESKTOP (TABELA) -->
        <div class="pedidos-desktop">
            <table class="tabela">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> ID</th>
                        <th><i class="fas fa-calendar"></i> Data</th>
                        <th><i class="fas fa-pizza-slice"></i> Itens</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-money-bill"></i> Valor</th>
                        <th><i class="fas fa-truck"></i> Entrega</th>
                    </tr>
                </thead>
                <tbody id="tabela-pedidos">
                    <?php while ($pedido = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?= $pedido['id'] ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></td>
                        <td style="max-width: 200px; overflow: hidden;"><?= nl2br(htmlspecialchars($pedido['itens'])) ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower(str_replace([' ', 'ã', 'ç'], ['', 'a', 'c'], $pedido['status'])) ?>">
                                <?= htmlspecialchars($pedido['status']) ?>
                            </span>
                        </td>
                        <td><strong>R$ <?= number_format($pedido['total'], 2, ',', '.') ?></strong></td>
                        <td><?= htmlspecialchars($pedido['tipo_entrega']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- PEDIDOS - MOBILE (CARDS) -->
        <div class="pedidos-mobile" id="cards-pedidos">
            <?php 
            $result->data_seek(0); // Reset para mobile cards
            while ($pedido = $result->fetch_assoc()): 
            ?>
            <div class="pedido-card">
                <div class="pedido-header">
                    <div class="pedido-id">#<?= $pedido['id'] ?></div>
                    <div class="pedido-data"><?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></div>
                </div>
                
                <div class="pedido-info">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-info-circle"></i> Status:</span>
                        <span class="status-badge status-<?= strtolower(str_replace([' ', 'ã', 'ç'], ['', 'a', 'c'], $pedido['status'])) ?>">
                            <?= htmlspecialchars($pedido['status']) ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-truck"></i> Entrega:</span>
                        <span class="info-value"><?= htmlspecialchars($pedido['tipo_entrega']) ?></span>
                    </div>
                    <?php if (!empty($pedido['observacoes'])): ?>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-comment"></i> Observações:</span>
                        <span class="info-value"><?= htmlspecialchars($pedido['observacoes']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="pedido-itens">
                    <strong><i class="fas fa-pizza-slice"></i> Itens do Pedido:</strong><br>
                    <?= nl2br(htmlspecialchars($pedido['itens'])) ?>
                </div>
                
                <div class="pedido-footer">
                    <div class="pedido-valor">R$ <?= number_format($pedido['total'], 2, ',', '.') ?></div>
                    <?php if ($pedido['status'] == 'Entregue'): ?>
                        <i class="fas fa-check-circle" style="color: #28a745; font-size: 20px;"></i>
                    <?php else: ?>
                        <i class="fas fa-clock" style="color: #ffc107; font-size: 20px;"></i>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <?php else: ?>
        
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <i class="fas fa-receipt"></i>
            <h3>Nenhum pedido encontrado</h3>
            <p>Você ainda não fez nenhum pedido ou não foi possível encontrar seus pedidos.</p>
            <a href="index.php" class="btn-primary">
                <i class="fas fa-pizza-slice"></i>
                Fazer Primeiro Pedido
            </a>
        </div>
        
        <?php endif; ?>
    </div>
</body>
</html>
        
        