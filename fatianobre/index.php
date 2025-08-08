<?php include 'conexao.php'; ?>



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzaria Fatia Nobre</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <link rel="icon" href="favicon.png" type="image/png">
</head>

 <script>
document.querySelectorAll('.tamanhos input[type="radio"]').forEach(function(radio) {
  radio.addEventListener('change', function() {
    // Remove seleção de todos os labels de todas as pizzas
    document.querySelectorAll('.tamanhos label').forEach(function(label) {
      label.classList.remove('selecionado');
    });
    // Adiciona seleção apenas ao label do radio clicado
    if (radio.checked) {
      radio.parentElement.classList.add('selecionado');
    }
  });
});
</script>

<body>

   <header class="top-bar">
  <div class="header-content">
    <div class="logo-titulo">
      <img src="img/logo.png" alt="Logo da Pizzaria Fatia Nobre" class="logo-img"/>
      <h2>Pizzaria Fatia Nobre</h2>
    </div>
    <nav>
      <a href="carrinho.php"><i class="fas fa-shopping-cart"></i></a>
      <a href="admin_login.php">Área Admin</a>
      <a href="meus_pedidos.php">Meus Pedidos</a>
    </nav>
  </div>
</header>


  
    <!-- Pizzas -->
    <section class="secao">
        <h2>Pizzas</h2>
        <div class="container-cards">

            <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Calabresa</h3>
              <p class="descricao">Molho de tomate, mussarela, calabresa.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

            <button class="botao-carrinho" 
                  data-pizza="Calabresa" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>


            <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Margherita </h3>
              <p class="descricao">Molho de tomate, mussarela de búfala, tomate cereja e manjericão.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

            <button class="botao-carrinho" 
                  data-pizza="Margherita" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>

            <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Quatro Queijos </h3>
              <p class="descricao">Molho de tomate, mussarela, provolone, parmesão e gorgonzola.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

            <button class="botao-carrinho" 
                  data-pizza="Queijo" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>

              <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Portuguesa </h3>
              <p class="descricao">Molho de tomate, mussarela, presunto, ovos, cebola, ervilha e azeitonas</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

            <button class="botao-carrinho" 
                  data-pizza="Portuguesa" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

             </div>

              <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Frango com Catupiry  </h3>
              <p class="descricao">Molho de tomate, mussarela, frango desfiado, catupiry e azeitonas.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

            <button class="botao-carrinho" 
                  data-pizza="Frango com Catupiry" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>

            <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Costela Desfiada  </h3>
              <p class="descricao">Molho barbecue, mussarela, costela desfiada e cebola roxa.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>
              
              <button class="botao-carrinho" 
                  data-pizza="Costela Desfiada" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>

            <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Bacon  </h3>
              <p class="descricao">Molho de tomate, mussarela, pedaços de bacon crocante.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

           <button class="botao-carrinho" 
                  data-pizza="Bacon" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>

            <div class="card">
              <img src="img/pizza.jpg" alt="Pizza">
              <h3>Pizza Picanha </h3>
              <p class="descricao">Molho de tomate, mussarela, tiras de picanha grelhada, cebola e chimichurri.</p>
              <p>Selecione o tamanho:</p>
              <div class="tamanhos">
                <label><input type="radio" name="tamanho_unico" value="P"> P <span> R$ 35,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="M"> M <span> R$ 50,00 </span></label>
                <label><input type="radio" name="tamanho_unico" value="G"> G <span> R$ 70,00 </span></label>
              </div>

            <button class="botao-carrinho" 
                  data-pizza="Picanha" 
                  data-nome="tamanho_unico">
                    Adicionar ao carrinho
            </button>

            </div>



    </section>


    <!-- BEBIDAS -->
    <section class="secao">
        <h2>Bebidas</h2>
        <div class="container-cards">

            <div class="card">
                <img src="img/refri.jpg" alt="Coca-Cola">
                <h3>Coca-Cola Lata</h3>
                <div class="preco-bebida">R$ 5,00</div>
                <button class="botao-carrinho">Adicionar ao carrinho</button>
            </div>
           
            <div class="card">
                <img src="img/refri.jpg" alt="Guaraná">
                <h3>Guaraná Lata</h3>
                <div class="preco-bebida">R$ 5,00</div>
                <button class="botao-carrinho">Adicionar ao carrinho</button>
            </div>

            <div class="card">
                <img src="img/suco.jpg" alt="Suco de Laranja">
                <h3>Suco de Laranja</h3>
                <div class="preco-bebida">R$ 6,50</div>
                <button class="botao-carrinho">Adicionar ao carrinho</button>
            </div>

            <div class="card">
                <img src="img/agua.jpg" alt="Água Mineral">
                <h3>Água Mineral</h3>
                <div class="preco-bebida">R$ 3,00</div>
                <button class="botao-carrinho">Adicionar ao carrinho</button>
            </div>
        </div>
    </section>

 <script>
  document.querySelectorAll('.botao-carrinho').forEach(btn => {
  btn.addEventListener('click', () => {
    // Se for pizza (tem data-pizza e data-nome)
    if (btn.dataset.pizza && btn.dataset.nome) {
      const nomePizza = btn.dataset.pizza;
      const grupoRadio = btn.dataset.nome;
      const tamanhoSelecionado = document.querySelector(`input[name="${grupoRadio}"]:checked`);

      if (tamanhoSelecionado) {
        const preco = tamanhoSelecionado.value === 'P' ? 35 : tamanhoSelecionado.value === 'M' ? 50 : 70;
        adicionarAoCarrinho(`Pizza ${nomePizza}`, tamanhoSelecionado.value, preco);
      } else {
        alert('Selecione um tamanho!');
      }
    } else {
      // Se for bebida, pega nome e preço do card
      const card = btn.closest('.card');
      const nome = card.querySelector('h3').textContent;
      const preco = card.querySelector('.preco-bebida').textContent.replace('R$', '').trim().replace(',', '.');
      adicionarAoCarrinho(nome, '', parseFloat(preco));
    }
  });
});

function adicionarAoCarrinho(nome, tamanho, preco) {
  const item = {
    nome: nome,
    tamanho: tamanho,
    preco: preco,
    quantidade: 1
  };

  let carrinho = JSON.parse(localStorage.getItem('carrinho')) || [];

  // Verifica se o item já existe no carrinho
  const itemExistente = carrinho.find(i => i.nome === nome && i.tamanho === tamanho);

  if (itemExistente) {
    itemExistente.quantidade += 1;
  } else {
    carrinho.push(item);
  }

  localStorage.setItem('carrinho', JSON.stringify(carrinho));

  // Redireciona para o carrinho
  window.location.href = 'carrinho.php';
}
</script>

<?php include 'sobre.php'; ?>
</body>
</html>
