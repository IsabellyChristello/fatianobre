
<?php
session_start();
include 'conexao.php';

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $tipo_entrega = $_POST['tipo_entrega'];
    $pagamento = $_POST['pagamento'];
    $observacoes = $_POST['observacoes'] ?? '';
    
    // Dados de endereço (só para delivery)
    $rua = $_POST['rua'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $complemento = $_POST['complemento'] ?? '';
    $referencia = $_POST['referencia'] ?? '';
    $troco = $_POST['troco'] ?? '';
    
    // Pega os itens do carrinho
    $itens_json = $_POST['itens_carrinho'];
    $total = $_POST['total'];
    
    if (!empty($nome) && !empty($telefone) && !empty($itens_json)) {
        // Insere o pedido no banco
        $sql = "INSERT INTO pedidos (nome, telefone, itens, tipo_entrega, rua, numero, complemento, referencia, pagamento, troco, total, status, data_pedido, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Novo', NOW(), ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssds", $nome, $telefone, $itens_json, $tipo_entrega, $rua, $numero, $complemento, $referencia, $pagamento, $troco, $total, $observacoes);
        
        if ($stmt->execute()) {
            $pedido_id = $conn->insert_id;
            $_SESSION['cliente_telefone'] = $telefone;
            $mensagem = "Pedido #$pedido_id realizado com sucesso!";
        } else {
            $erro = "Erro ao processar pedido. Tente novamente.";
        }
    } else {
        $erro = "Preencha todos os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pizzaria Fatia Nobre</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/favicon.png" type="image/png">
    <style>
        .checkout-container { max-width: 800px; margin: 40px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.10); padding: 32px; }
        .checkout-title { color: #970809; font-size: 28px; margin-bottom: 24px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; color: #970809; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; }
        .form-row { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; }
        .delivery-fields { display: none; background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 16px; }
        .delivery-fields.show { display: block; }
        .troco-field { display: none; }
        .troco-field.show { display: block; }
        .btn-finalizar { background: #970809; color: #fff; border: none; border-radius: 8px; padding: 15px 32px; font-size: 18px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 20px; }
        .btn-finalizar:hover { background: #c71c1c; }
        .resumo-pedido { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 24px; }
        .resumo-item { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .resumo-total { font-weight: bold; font-size: 18px; color: #970809; border-top: 2px solid #ddd; padding-top: 12px; margin-top: 12px; }
        .mensagem { background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        .erro { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header class="top-bar">
        <div class="header-content">
            <div class="logo-titulo">
                <img src="logo.jpg" alt="Logo da Pizzaria Fatia Nobre" class="logo-img"/>
                <a href="index.php" style="text-decoration:none; color:inherit;">
                    <h2>Pizzaria Fatia Nobre</h2>
                </a>
            </div>
            <nav>
                <a href="carrinho.php"><i class="fas fa-shopping-cart"></i></a>
                <a href="index.php">Início</a>
            </nav>
        </div>
    </header>

    <div class="checkout-container">
        <h1 class="checkout-title">Finalizar Pedido</h1>
        
        <?php if ($mensagem): ?>
    <div class="mensagem"><?= $mensagem ?></div>
    <div style="text-align: center; margin-top: 20px;">
        <button onclick="window.location.href='index.php'" class="btn-finalizar">Fazer Novo Pedido</button>
    </div>
    <script>
        localStorage.removeItem('carrinho');
        localStorage.removeItem('dadosFormulario');
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 8000);
    </script>
<?php endif; ?>
        
        <?php if ($erro): ?>
            <div class="erro"><?= $erro ?></div>
        <?php endif; ?>

        <!-- Resumo do Pedido -->
        <div class="resumo-pedido">
            <h3>Resumo do Pedido</h3>
            <div id="resumo-itens"></div>
            <div class="resumo-total">
                <div class="resumo-item">
                    <span>Total:</span>
                    <span id="total-pedido">R$ 0,00</span>
                </div>
            </div>
        </div>

        <form method="post" id="form-checkout">
            <input type="hidden" name="itens_carrinho" id="itens_carrinho">
            <input type="hidden" name="total" id="total_valor">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" name="nome" id="nome" required>
                </div>
                <div class="form-group">
                    <label for="telefone">Telefone *</label>
                    <input type="tel" name="telefone" id="telefone" required placeholder="(11) 99999-9999">
                </div>
            </div>

            <div class="form-group">
                <label for="tipo_entrega">Tipo de Entrega *</label>
                <select name="tipo_entrega" id="tipo_entrega" required onchange="toggleDelivery()">
                    <option value="">Selecione</option>
                    <option value="Retirada">Retirada no Local</option>
                    <option value="Delivery">Delivery</option>
                </select>
            </div>

            <div id="delivery-fields" class="delivery-fields">
                <h4>Endereço para Entrega</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label for="rua">Rua/Avenida</label>
                        <input type="text" name="rua" id="rua">
                    </div>
                    <div class="form-group">
                        <label for="numero">Número</label>
                        <input type="text" name="numero" id="numero">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="complemento">Complemento</label>
                        <input type="text" name="complemento" id="complemento" placeholder="Apto, bloco, etc.">
                    </div>
                    <div class="form-group">
                        <label for="referencia">Ponto de Referência</label>
                        <input type="text" name="referencia" id="referencia">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="pagamento">Forma de Pagamento *</label>
                <select name="pagamento" id="pagamento" required onchange="toggleTroco()">
                    <option value="">Selecione</option>
                    <option value="dinheiro">Dinheiro</option>
                    <option value="pix">Pix</option>
                    <option value="cartao">Cartão (na entrega)</option>
                </select>
            </div>

            <div id="troco-field" class="form-group troco-field">
                <label for="troco">Troco para quanto?</label>
                <input type="text" name="troco" id="troco" placeholder="Ex: R$ 50,00">
            </div>

            <div class="form-group">
                <label for="observacoes">Observações</label>
                <textarea name="observacoes" id="observacoes" rows="3" placeholder="Ex: sem cebola, ponto de referência, etc."></textarea>
            </div>

            <button type="submit" class="btn-finalizar">Finalizar Pedido</button>
        </form>
    </div>

    <script>
        // Carrega itens do carrinho
        function carregarDados() {
            const carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];
            
            // Preenche resumo do carrinho
            const resumoItens = document.getElementById('resumo-itens');
            const totalElement = document.getElementById('total-pedido');
            
            let total = 0;
            let itensTexto = [];
            
            resumoItens.innerHTML = '';
            
            carrinho.forEach(item => {
                const itemTotal = item.preco * item.quantidade;
                total += itemTotal;
                
                const itemDiv = document.createElement('div');
                itemDiv.className = 'resumo-item';
                itemDiv.innerHTML = `
                    <span>${item.quantidade}x ${item.nome} (${item.tamanho})</span>
                    <span>R$ ${itemTotal.toFixed(2).replace('.', ',')}</span>
                `;
                resumoItens.appendChild(itemDiv);
                
                itensTexto.push(`${item.quantidade}x ${item.nome} (${item.tamanho}) - R$ ${itemTotal.toFixed(2)}`);
            });
            
            totalElement.textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
            
            // Preenche campos hidden
            document.getElementById('itens_carrinho').value = itensTexto.join('\n');
            document.getElementById('total_valor').value = total.toFixed(2);
            
            if (carrinho.length === 0) {
                resumoItens.innerHTML = '<p>Carrinho vazio. <a href="index.php">Voltar ao cardápio</a></p>';
                document.querySelector('.btn-finalizar').disabled = true;
            }
        }
        
        function toggleDelivery() {
            const tipo = document.getElementById('tipo_entrega').value;
            const deliveryFields = document.getElementById('delivery-fields');
            
            if (tipo === 'Delivery') {
                deliveryFields.classList.add('show');
                document.getElementById('rua').required = true;
                document.getElementById('numero').required = true;
            } else {
                deliveryFields.classList.remove('show');
                document.getElementById('rua').required = false;
                document.getElementById('numero').required = false;
            }
        }
        
        function toggleTroco() {
            const pagamento = document.getElementById('pagamento').value;
            const trocoField = document.getElementById('troco-field');
            
            if (pagamento === 'dinheiro') {
                trocoField.classList.add('show');
            } else {
                trocoField.classList.remove('show');
            }
        }

        // CSS para animação
        const style = document.createElement('style');
        style.textContent = `
            @keyframes bounce {
                0%, 20%, 60%, 100% { transform: translate(-50%, -50%) translateY(0); }
                40% { transform: translate(-50%, -50%) translateY(-10px); }
                80% { transform: translate(-50%, -50%) translateY(-5px); }
            }
        `;
        document.head.appendChild(style);
        
        // Carrega dados ao abrir a página
        document.addEventListener('DOMContentLoaded', carregarDados);
    </script>

    <!-- DEBUG -->
    <?php if ($mensagem): ?>
        <script>
            console.log('Link do WhatsApp: <?= $whatsapp_gerado ?>');
            console.log('Telefone: <?= $telefone ?>');
        </script>
    <?php endif; ?>

</body>
</html>