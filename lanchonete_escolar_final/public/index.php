<?php
require_once __DIR__ . '/../app/config.php';

/* -----------------------------------------------------------
   Lê filtros vindos por GET:
   - cat: categoria selecionada (todos | doces | salgados | bebidas)
   - q  : termo de busca por nome do produto
----------------------------------------------------------- */
$cat = strtolower(trim($_GET['cat'] ?? 'todos'));
$q   = trim($_GET['q'] ?? '');

/* Mapa: rótulo da interface -> valor salvo no banco */
$map = ['doces' => 'doce', 'salgados' => 'salgado', 'bebidas' => 'bebida'];

/* Montagem progressiva do SQL com parâmetros (prepared statement) */
$params = [];
$sql = "SELECT id, name, price, image_url, category FROM products WHERE 1=1";

/* Filtro por categoria (aplica somente se não for 'todos' e existir no mapa) */
if ($cat !== 'todos' && isset($map[$cat])) {
  $sql .= " AND category = ?";
  $params[] = $map[$cat];
}

/* Filtro por termo de busca (LIKE) — usa wildcard nos dois lados */
if ($q !== '') {
  $sql .= " AND name LIKE ?";
  $params[] = '%' . $q . '%';
}

/* Ordenação: mais novos (id DESC) primeiro */
$sql .= " ORDER BY id DESC";

/* Executa consulta preparada */
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

/* Helpers da view:
   - active($c,$e): retorna ' active' se a categoria atual ($c) for igual à esperada ($e)
   - filter_url($cat,$q): reconstrói a URL mantendo filtros (usa base_href p/ caminho relativo)
*/
function active($c, $e) {
  return $c === $e ? ' active' : '';
}
function filter_url($cat, $q) {
  $base = 'index.php?cat=' . urlencode($cat);
  if ($q !== '') $base .= '&q=' . urlencode($q);
  return base_href($base);
}
?>

<?php include __DIR__ . '/../app/includes/header.php'; ?>

<h2 class="mb-4">Cardápio</h2>

<!-- Barra de filtros (categorias) + busca -->
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">

  <!-- Botões de categoria (apenas trocam o parâmetro cat na URL) -->
  <div class="btn-group" role="group">
    <a class="btn btn-brand-ghost<?php echo active($cat, 'todos'); ?>"
       href="<?php echo filter_url('todos', $q); ?>">Todos</a>

    <a class="btn btn-brand-ghost<?php echo active($cat, 'doces'); ?>"
       href="<?php echo filter_url('doces', $q); ?>">Doces</a>

    <a class="btn btn-brand-ghost<?php echo active($cat, 'salgados'); ?>"
       href="<?php echo filter_url('salgados', $q); ?>">Salgados</a>

    <a class="btn btn-brand-ghost<?php echo active($cat, 'bebidas'); ?>"
       href="<?php echo filter_url('bebidas', $q); ?>">Bebidas</a>
  </div>

  <!-- Formulário de busca por nome (mantém a categoria atual via campo hidden) -->
  <form method="get" class="ms-auto d-flex gap-2" action="<?php echo base_href('index.php'); ?>">
    <input type="hidden" name="cat" value="<?php echo htmlspecialchars($cat); ?>">
    <input type="text"
           name="q"
           value="<?php echo htmlspecialchars($q); ?>"
           class="form-control"
           placeholder="Buscar por nome...">
    <button class="btn btn-brand">Buscar</button>

    <!-- Botão para limpar filtros (só aparece se houver filtro aplicado) -->
    <?php if ($q !== '' || $cat !== 'todos'): ?>
      <a class="btn btn-outline-secondary" href="<?php echo base_href('index.php'); ?>">Limpar</a>
    <?php endif; ?>
  </form>
</div>

<!-- Grid de produtos -->
<div class="row g-3">
  <?php if (!$products): ?>
    <!-- Nenhum resultado para os filtros aplicados -->
    <div class="col-12">
      <div class="alert alert-warning">Nenhum produto encontrado.</div>
    </div>
  <?php endif; ?>

  <?php foreach ($products as $p): ?>
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="card product-card card-elevated h-100">
        <!-- Imagem do produto (fallback para placeholder se a URL quebrar) -->
        <img
          src="<?php echo htmlspecialchars($p['image_url']); ?>"
          class="card-img-top"
          alt="<?php echo htmlspecialchars($p['name']); ?>"
          onerror="this.src='https://via.placeholder.com/600x350?text=Produto';">

        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>

          <!-- Preço formatado em BRL -->
          <p class="text-brand fw-bold mb-1"><?php echo money_br($p['price']); ?></p>

          <!-- Categoria legível (mostra rótulo amigável) -->
          <small class="text-muted">
            <?php
              echo $p['category'] === 'doce'
                    ? 'Doce'
                    : ($p['category'] === 'salgado' ? 'Salgado' : 'Bebida');
            ?>
          </small>

          <!-- Form para adicionar ao carrinho:
               - action=add
               - id do produto
               - quantidade (mínimo 1)
               O form posta para cart/cart.php, que manipula a sessão do carrinho. -->
          <form action="<?php echo base_href('cart/cart.php'); ?>"
                method="post"
                class="mt-auto d-flex gap-2 align-items-center">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id"     value="<?php echo (int) $p['id']; ?>">
            <input type="number" name="qty"    value="1" min="1"
                   class="form-control" style="max-width:100px" required>
            <button class="btn btn-brand">Adicionar</button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../app/includes/footer.php'; ?>
