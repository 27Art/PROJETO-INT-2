<?php
// -----------------------------------------------------------------------------
// Carrega configurações/auxiliares (conexão $pdo, base_href, redirect, etc.)
require_once __DIR__ . '/../../app/config.php';

// Protege a rota do carrinho: só quem está logado pode comprar
if (!is_logged_in()) {
  $_SESSION['flash'] = 'Faça login para comprar.';
  redirect('login.php'); // manda para a tela de login e encerra a execução
}

// Garante que o carrinho exista na sessão (array associativo: product_id => quantidade)
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// ---------------------------
// TRATAMENTO DE REQUISIÇÕES
// ---------------------------
// O carrinho é manipulado via POST (adicionar item, atualizar quantidades)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  // Adicionar item ao carrinho
  if ($action === 'add') {
    $id  = (int) ($_POST['id']  ?? 0);           // id do produto
    $qty = max(1, (int) ($_POST['qty'] ?? 1));   // quantidade mínima = 1

    if ($id > 0) {
      // Soma a quantidade ao que já existe; se não existir, inicia com $qty
      $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
      $_SESSION['flash'] = 'Produto adicionado ao carrinho!';
    }

    // PRG (Post/Redirect/Get): evita re-envio do formulário ao atualizar a página
    redirect('cart/cart.php');

  // Atualizar quantidades (pode remover itens colocando 0)
  } elseif ($action === 'update') {
    // Espera um array no formato q[ID] = quantidade
    foreach (($_POST['q'] ?? []) as $id => $q) {
      $id = (int) $id;
      $q  = max(0, (int) $q); // 0 remove; mínimo 0

      if ($q === 0) {
        unset($_SESSION['cart'][$id]);  // remove item do carrinho
      } else {
        $_SESSION['cart'][$id] = $q;    // atualiza a quantidade
      }
    }

    $_SESSION['flash'] = 'Carrinho atualizado.';
    redirect('cart/cart.php'); // PRG
  }
}

// ---------------------------
// MONTAGEM DOS ITENS/TOTAIS
// ---------------------------
$items = [];       // itens prontos para exibir na tabela
$total = 0.0;      // total do carrinho (soma de subtotais)

if ($_SESSION['cart']) {
  // Monta a lista de IDs de produtos presentes no carrinho
  // array_keys: pega os IDs do carrinho
  // array_map('intval', ...): garante que são inteiros (mitiga injeção)
  // implode(',', ...): vira "1,2,3" para usar no IN()
  $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));

  // Busca nome e preço atuais do catálogo.
  // Observação: a segurança aqui vem do cast para inteiro; não há entrada do usuário crua.
  $stmt = $pdo->query("SELECT id,name,price FROM products WHERE id IN ($ids)");

  // Cria um mapa id => dados do produto para acesso rápido
  $map = [];
  foreach ($stmt as $r) {
    $map[$r['id']] = $r;
  }

  // Varre o carrinho para montar os itens que realmente existem no catálogo
  foreach ($_SESSION['cart'] as $pid => $qty) {
    if (!isset($map[$pid])) continue; // se o produto não existir mais, ignora

    $name     = $map[$pid]['name'];
    $price    = (float) $map[$pid]['price'];
    $subtotal = $price * $qty;
    $total   += $subtotal;

    // Estrutura usada para renderizar a tabela
    $items[] = [
      'id'       => $pid,
      'name'     => $name,
      'price'    => $price,
      'qty'      => $qty,
      'subtotal' => $subtotal
    ];
  }
}
?>

<?php // Cabeçalho/menus
include __DIR__ . '/../../app/includes/header.php'; ?>

<h2 class="mb-3">Carrinho</h2>

<?php if (!$items): // Caso o carrinho esteja vazio ?>
  <div class="alert alert-warning">
    Seu carrinho está vazio.
    <a href="<?php echo base_href('index.php'); ?>">Ir para o cardápio</a>
  </div>

<?php else: // Tem itens no carrinho ?>
  <!-- Form para atualizar quantidades (0 remove o item) -->
  <form method="post" class="mb-4">
    <input type="hidden" name="action" value="update">

    <div class="table-responsive">
      <table class="table align-middle table-hover">
        <thead class="table-brand">
          <tr>
            <th>Produto</th>
            <th>Preço</th>
            <th>Qtde</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?php echo htmlspecialchars($it['name']); // evita XSS ?></td>
              <td><?php echo money_br($it['price']);      // formata moeda BR ?></td>
              <td style="max-width:130px">
                <!-- Campo para mudar a quantidade: name="q[ID]" -->
                <input
                  type="number"
                  name="q[<?php echo $it['id']; ?>]"
                  value="<?php echo (int) $it['qty']; ?>"
                  min="0"
                  class="form-control">
                <div class="form-text">0 remove o item</div>
              </td>
              <td class="fw-bold"><?php echo money_br($it['subtotal']); ?></td>
            </tr>
          <?php endforeach; ?>

          <tr>
            <td colspan="3" class="text-end fw-bold">Total:</td>
            <td class="fw-bold text-brand"><?php echo money_br($total); ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?php echo base_href('index.php'); ?>">
        Continuar comprando
      </a>
      <button class="btn btn-brand-ghost" type="submit">
        Atualizar quantidades
      </button>
    </div>
  </form>

  <!-- Bloco de pagamento/checkout -->
  <div class="card card-elevated">
    <div class="card-body">
      <h4 class="mb-3">Pagamento</h4>

      <!-- Envia para o checkout (no servidor, o total é recalculado por segurança) -->
      <form method="post" action="<?php echo base_href('cart/checkout.php'); ?>" id="checkoutForm">
        <!-- total é enviado só para exibir/validar no front;
             no back-end o total é sempre recalculado -->
        <input type="hidden" name="total" value="<?php echo htmlspecialchars($total); ?>">

        <!-- Escolha da forma de pagamento -->
        <div class="mb-3">
          <label class="form-label">Forma de pagamento</label>

          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="payCard" value="credit_card" checked>
            <label class="form-check-label" for="payCard">Cartão de crédito</label>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="payCash" value="cash">
            <label class="form-check-label" for="payCash">Dinheiro</label>
          </div>
        </div>

        <!-- Campo exibido apenas quando a opção "Dinheiro" estiver selecionada -->
        <div id="cashFields" class="mb-3" style="display:none">
          <label class="form-label" for="cashGiven">Valor entregue (dinheiro)</label>
          <input
            type="number"
            step="0.01"
            min="0"
            class="form-control"
            id="cashGiven"
            name="cash_given"
            placeholder="Ex: 20.00">
          <div class="form-text">
            Troco: <span id="changeValue">R$ 0,00</span>
          </div>
        </div>

        <button class="btn btn-success rounded-pill px-4">Finalizar compra</button>
      </form>
    </div>
  </div>

  <script>
    // -------------------------------------------
    // JS do pagamento em dinheiro (cálculo troco)
    // -------------------------------------------

    // Pega referências de elementos
    const payCard    = document.getElementById('payCard');
    const payCash    = document.getElementById('payCash');
    const cashFields = document.getElementById('cashFields');
    const cashGiven  = document.getElementById('cashGiven');
    const changeValue= document.getElementById('changeValue');

    // Total do carrinho vindo do PHP (como número)
    const total = parseFloat(<?php echo json_encode($total); ?>);

    // Formata número como moeda BRL no front
    function formatBR(v) {
      return v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    // Mostra/esconde campo de dinheiro e calcula o troco ao digitar
    function updateCashUI() {
      cashFields.style.display = payCash.checked ? 'block' : 'none';

      const val = parseFloat(cashGiven.value || '0');  // valor fornecido pelo cliente
      const change = Math.max(0, val - total);         // troco não pode ser negativo
      changeValue.textContent = formatBR(change);
    }

    // Atualiza UI quando troca a forma de pagamento
    [payCard, payCash].forEach(el => el.addEventListener('change', updateCashUI));

    // Recalcula troco enquanto digita no campo "dinheiro"
    if (cashGiven) cashGiven.addEventListener('input', updateCashUI);

    // Inicializa estado ao carregar
    updateCashUI();

    // Validação no submit: em dinheiro, o valor entregue deve ser >= total
    document.getElementById('checkoutForm').addEventListener('submit', (e) => {
      if (payCash.checked) {
        const val = parseFloat(cashGiven.value || '0');
        if (isNaN(val) || val < total) {
          e.preventDefault();
          alert('O valor em dinheiro precisa ser igual ou maior que o total.');
        }
      }
    });
  </script>
<?php endif; ?>

<?php // Rodapé
include __DIR__ . '/../../app/includes/footer.php'; ?>
