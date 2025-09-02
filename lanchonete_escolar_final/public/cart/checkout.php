<?php
// -------------------------------------------------------------
// CHECKOUT: finaliza a compra, grava em `sales` e `sale_items`
// -------------------------------------------------------------

require_once __DIR__ . '/../../app/config.php';

// Precisa estar logado para finalizar
if (!is_logged_in()) redirect('login.php');

// Carrinho atual na sessão (product_id => quantidade)
$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
  $_SESSION['flash'] = 'Carrinho vazio.';
  redirect('index.php');
}

/* -------------------------------------------------------------
   Busca dados atuais dos produtos presentes no carrinho.
   - Montamos um array de IDs inteiros e validamos > 0
   - Usamos placeholders (?) para o IN (...) com PDO
------------------------------------------------------------- */
$ids = array_keys($cart);
$ids = array_values(array_filter(array_map('intval', $ids), fn($v) => $v > 0));

if (!$ids) {
  $_SESSION['flash'] = 'Carrinho inválido.';
  redirect('index.php');
}

/* SELECT com placeholders (IN (?, ?, ...)) */
$place = implode(',', array_fill(0, count($ids), '?'));
$stmt  = $pdo->prepare("SELECT id, name, price FROM products WHERE id IN ($place)");
$stmt->execute($ids);

/* Mapa id => {name, price} para acesso rápido */
$prodMap = [];
foreach ($stmt as $r) {
  $prodMap[(int)$r['id']] = [
    'name'  => $r['name'],
    'price' => (float)$r['price'],
  ];
}

/* -------------------------------------------------------------
   Monta os itens válidos da compra e calcula o total:
   - Ignora produtos que não existem mais no catálogo.
   - "Fotografa" o nome do produto (product_name) para o histórico.
------------------------------------------------------------- */
$lineItems = [];
$total = 0.0;

foreach ($cart as $pid => $q) {
  $pid = (int)$pid;
  $q   = max(1, (int)$q);              // quantidade mínima = 1

  if (!isset($prodMap[$pid])) continue; // produto removido do catálogo -> ignora

  $name     = $prodMap[$pid]['name'];
  $price    = $prodMap[$pid]['price'];
  $subtotal = $price * $q;
  $total   += $subtotal;

  $lineItems[] = [
    'product_id'   => $pid,
    'product_name' => $name,  // nome "congelado" no item da venda (independe da tabela products depois)
    'quantity'     => $q,
    'unit_price'   => $price
  ];
}

if (!$lineItems) {
  $_SESSION['flash'] = 'Seu carrinho não contém itens válidos.';
  redirect('index.php');
}

/* -------------------------------------------------------------
   Forma de pagamento e validações (troco)
   - Se for dinheiro, exige cash_given >= total e calcula change
------------------------------------------------------------- */
$payment    = $_POST['payment'] ?? 'credit_card';
$cash_given = null;
$change     = null;

if ($payment === 'cash') {
  $cash_given = (float)($_POST['cash_given'] ?? 0);
  if ($cash_given < $total) {
    $_SESSION['flash'] = 'Valor em dinheiro insuficiente.';
    redirect('cart/cart.php');
  }
  $change = $cash_given - $total;
}

/* -------------------------------------------------------------
   Persistência em transação:
   1) Insere a venda em `sales`
   2) Insere cada item em `sale_items`
   - Se algo falhar, faz rollback para não ficar venda pela metade
------------------------------------------------------------- */
$pdo->beginTransaction();

try {
  // Cabeçalho da venda (sales)
  $stmtSale = $pdo->prepare("
    INSERT INTO sales (user_id, total, payment_method, cash_given, change_amount, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
  ");
  $stmtSale->execute([$_SESSION['user']['id'], $total, $payment, $cash_given, $change]);
  $sale_id = (int)$pdo->lastInsertId();

  // Itens da venda (sale_items)
  // Observação: a FK de product_id em sale_items deve estar ON DELETE SET NULL.
  // Assim, se o produto for excluído depois, o histórico permanece.
  $stmtItem = $pdo->prepare("
    INSERT INTO sale_items (sale_id, product_id, product_name, quantity, unit_price)
    VALUES (?, ?, ?, ?, ?)
  ");

  foreach ($lineItems as $it) {
    $stmtItem->execute([
      $sale_id,
      $it['product_id'],    // pode virar NULL futuramente se o produto for apagado (FK ON DELETE SET NULL)
      $it['product_name'],  // nome salvo no histórico
      $it['quantity'],
      $it['unit_price']
    ]);
  }

  // Tudo certo: confirma a transação
  $pdo->commit();

  // Limpa o carrinho e envia feedback
  $_SESSION['cart'] = [];
  $_SESSION['flash'] = 'Compra finalizada com sucesso!';
  redirect('index.php');

} catch (Exception $e) {
  // Qualquer erro: desfaz tudo
  $pdo->rollBack();
  $_SESSION['flash'] = 'Erro ao finalizar compra: ' . $e->getMessage();
  redirect('cart/cart.php');
}
