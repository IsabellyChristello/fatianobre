<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - Pizzaria Fatia Nobre</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/favicon.png" type="image/png">
</head>
<body>

<header class="top-bar">
    <div class="header-content">
        <div class="logo-titulo">
            <img src="img/logo.png" alt="Logo da Pizzaria Fatia Nobre" class="logo-img"/>
            <h2>Pizzaria Fatia Nobre</h2>
        </div>
        <nav>
            <a href="carrinho.php"><i class="fas fa-shopping-cart"></i></a>
            <a href="index.php">Início</a>
            <a href="admin_login.php">Área Admin</a>
        </nav>
    </div>
</header>

<section class="itens-carrinho">
    <h2>Seu Carrinho</h2>
    
    <div class="itens-tabela">
        <div class="linha-titulo">
            <span>Produto</span>
            <span>Tamanho</span>
            <span>Quantidade</span>
            <span>Valor Unitário</span>
            <span>Remover</span>
        </div>
        <div id="itens-carrinho"></div>
    </div>
    
    <div class="observacao-area">
        <label for="obs-pizza">Observações (opcional):</label>
        <textarea id="obs-pizza" rows="3" placeholder="Ex: sem cebola, sem tomate, massa fina..."></textarea>
    </div>
    
    <div class="total-area">
        <h3 id="valor-total">Total: R$ 0,00</h3>
    </div>
    
    <div class="botoes-carrinho">
        <button class="voltar-cardapio" onclick="window.location.href='index.php'">
            ← Continuar Comprando
        </button>
        <button class="botao-finalizar" onclick="irParaCheckout()" id="btn-finalizar">
            Finalizar Pedido →
        </button>
    </div>
    
    <div id="carrinho-vazio" style="display: none; text-align: center; padding: 40px;">
        <h3>Seu carrinho está vazio</h3>
        <p>Adicione algumas deliciosas pizzas ao seu carrinho!</p>
        <button onclick="window.location.href='index.php'" class="botao-finalizar">
            Ver Cardápio
        </button>
    </div>
</section>
</style>

<script>
const carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
const container = document.getElementById("itens-carrinho");
const carrinhoVazio = document.getElementById("carrinho-vazio");
const btnFinalizar = document.getElementById("btn-finalizar");
let total = 0;

const tamanhosCm = { P: '35cm', M: '40cm', G: '45cm' };

function carregarCarrinho() {
    container.innerHTML = '';
    total = 0;
    
    if (carrinho.length === 0) {
        document.querySelector('.itens-tabela').style.display = 'none';
        document.querySelector('.observacao-area').style.display = 'none';
        document.querySelector('.total-area').style.display = 'none';
        document.querySelector('.botoes-carrinho').style.display = 'none';
        carrinhoVazio.style.display = 'block';
        return;
    }

    carrinho.forEach((item, index) => {
    const subtotal = item.preco * item.quantidade;
    total += subtotal;
    
    const linha = document.createElement("div");
    linha.className = "linha-item";
    linha.innerHTML = `
        <span><strong>${item.nome}</strong></span>
        <span>${item.tamanho} (${tamanhosCm[item.tamanho]})</span>
        <span>
            <div class="quantidade-controles">
                <button onclick="alterarQuantidade(${index}, -1)">-</button>
                <span>${item.quantidade}</span>
                <button onclick="alterarQuantidade(${index}, 1)">+</button>
            </div>
        </span>
        <span>R$ ${item.preco.toFixed(2).replace('.', ',')}</span>
        <span>
            <button class="lixeira" onclick="removerItem(${index})" title="Remover item">
                🗑️
            </button>
        </span>
    `;
    container.appendChild(linha);
});
    
    document.getElementById('valor-total').textContent = `Total: R$ ${total.toFixed(2).replace('.', ',')}`;
    btnFinalizar.disabled = false;
}

function alterarQuantidade(index, delta) {
    carrinho[index].quantidade += delta;
    if (carrinho[index].quantidade <= 0) {
        carrinho.splice(index, 1);
    }
    localStorage.setItem("carrinho", JSON.stringify(carrinho));
    carregarCarrinho();
}

function removerItem(index) {
    if (confirm('Remover este item do carrinho?')) {
        carrinho.splice(index, 1);
        localStorage.setItem("carrinho", JSON.stringify(carrinho));
        carregarCarrinho();
    }
}

function irParaCheckout() {
    if (carrinho.length === 0) {
        alert('Carrinho vazio!');
        return;
    }
    
    // Salva observações no localStorage
    const observacoes = document.getElementById('obs-pizza').value;
    localStorage.setItem('observacoes', observacoes);
    
    // Vai para checkout
    window.location.href = 'checkout.php';
}

// Carrega carrinho ao abrir a página
document.addEventListener('DOMContentLoaded', carregarCarrinho);
</script>

</body>
</html>