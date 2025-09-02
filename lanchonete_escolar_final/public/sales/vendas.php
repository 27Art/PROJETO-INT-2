<?php
require_once __DIR__ . '/../../app/config.php';
if (!is_logged_in()) redirect('login.php');  // somente usuários logados podem ver o histórico

/* ----------------------------------------------------------------------
   Cabeçalho das vendas:
   - Admin: vê TODAS as vendas (JOIN com users para mostrar o nome do comprador).
   - Usuário comum: vê apenas as vendas do PRÓPRIO usuário.
   ---------------------------------------------------------------------- */
if (is_admin()) {
  // Admin: consulta direta (sem parâmetros) trazendo todas as vendas
  $stmt = $pdo->query("
    SELECT s.id, s.total, s.payment_method, s.cash_given, s.change_amount, s.created_at,
           u.name AS buyer
    FROM sales s
    JOIN users u ON u.id = s.user_id
    ORDER BY s.id DESC
  ");
} else {
  // Usuário comum: prepared statement com filtro por user_id da sessão
  $stmt = $pdo->prepare("
    SELECT s.id, s.total, s.payment_method, s.cash_given, s.change_amount, s.created_at,
           u.name AS buyer
    FROM sales s
    JOIN users u ON u.id = s.user_id
    WHERE s.user_id = ?
    ORDER BY s.id DESC
  ");
  $stmt->execute([$_SESSION['user']['id']]);
}
$sales = $stmt->fetchAll();

/* ----------------------------------------------------------------------
   Itens das vendas:
   - Lemos DIRETAMENTE de sale_items (product_name, quantity, unit_price)
   - NÃO fazemos JOIN em products para que o histórico não dependa do catálogo
     (se o produto foi excluído, o histórico permanece via product_name).
   - $itemMap: array indexado por sale_id contendo as linhas de itens.
   ---------------------------------------------------------------------- */
$itemMap = [];
if ($sales) {
  // Prepara lista de IDs de vendas 
  $ids = array_map(fn($s) => (int)$s['id'], $sales);
  $place = implode(',', array_fill(0, count($ids), '?'));

  $it = $pdo->prepare("
    SELECT sale_id, product_name AS name, quantity, unit_price
    FROM sale_items
    WHERE sale_id IN ($place)
    ORDER BY sale_id DESC, id ASC
  ");
  $it->execute($ids);

  // Agrupa por sale_id para facilitar a renderização
  foreach ($it as $row) {
    $itemMap[(int)$row['sale_id']][] = $row;
  }
}
?>

<?php include __DIR__ . '/../../app/includes/header.php'; ?>
<h2 class="mb-3">Histórico de Vendas</h2>

<?php if (!$sales): ?>
  <!-- Sem registros para mostrar -->
  <div class="alert alert-info">Nenhuma venda encontrada.</div>

<?php else: ?>
  <!-- Lista cada venda em um card -->
  <?php foreach ($sales as $s): ?>
    <div class="card mb-3 card-elevated">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="mb-0">
            <!-- ID da venda + nome do comprador (para admin; para usuário é o próprio nome) -->
            Venda #<?php echo (int)$s['id']; ?> — <?php echo htmlspecialchars($s['buyer']); ?>
          </h5>
          <span class="badge bg-brand-soft">
            <!-- Rótulo legível da forma de pagamento -->
            <?php echo $s['payment_method'] === 'cash' ? 'Dinheiro' : 'Cartão'; ?>
          </span>
        </div>

        <!-- Data/hora da venda (created_at) -->
        <div class="text-muted small mb-2">
          <?php echo htmlspecialchars($s['created_at']); ?>
        </div>

        <!-- Tabela com os itens dessa venda -->
        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Produto</th>
                <th>Qtde</th>
                <th>Unitário</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach (($itemMap[(int)$s['id']] ?? []) as $it): ?>
              <tr>
                <!-- product_name já vem “congelado” em sale_items -->
                <td><?php echo htmlspecialchars($it['name']); ?></td>
                <td><?php echo (int)$it['quantity']; ?></td>
                <td><?php echo money_br($it['unit_price']); ?></td>
                <td><?php echo money_br($it['unit_price'] * $it['quantity']); ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Totais e, se for dinheiro, exibe valor entregue e troco -->
        <div class="d-flex gap-3">
          <div>
            <strong>Total:</strong>
            <span class="text-brand fw-bold"><?php echo money_br($s['total']); ?></span>
          </div>

          <?php if ($s['payment_method'] === 'cash'): ?>
            <div><strong>Dinheiro:</strong> <?php echo money_br($s['cash_given']); ?></div>
            <div><strong>Troco:</strong>   <?php echo money_br($s['change_amount']); ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/../../app/includes/footer.php'; ?>
