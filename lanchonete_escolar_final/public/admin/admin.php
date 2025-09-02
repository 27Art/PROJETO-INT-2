<?php /* ==========================================
OBJETIVO: Gerenciar produtos (criar e excluir)

============================================== */ ?>

<?php
// Carrega config: conexão PDO ($pdo), helpers (is_admin, money_br, base_href, redirect, etc.)
require_once __DIR__ . '/../../app/config.php';

// Bloqueia acesso de quem não é admin
if (!is_admin()) {
  $_SESSION['flash'] = 'Acesso restrito ao administrador.';
  redirect('index.php');
}

/* ---------------- CSRF ----------------
   Gera/recupera um token de formulário para evitar "Falsificação de Solicitação entre Sites".
   Esse token será enviado no POST e validado antes de executar ações sensíveis.
---------------------------------------*/
if (empty($_SESSION['csrf_admin'])) {
  $_SESSION['csrf_admin'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_admin'];

$err = $ok = ''; // mensagens de erro/sucesso para feedback na tela

/* ------------- TRATAMENTO DE POST (Create/Delete) ------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Confere CSRF
  $token = $_POST['csrf'] ?? '';
  if (!hash_equals($_SESSION['csrf_admin'], $token)) {
    $err = 'Token inválido. Recarregue a página.';
  } else {
    $action = $_POST['action'] ?? '';

    /* ------------------ CRIAR PRODUTO ------------------ */
    if ($action === 'create') {
      // Sanitiza e valida campos
      $name = trim($_POST['name'] ?? '');
      $price = (float) ($_POST['price'] ?? 0);
      $image_url = trim($_POST['image_url'] ?? '');
      $category = $_POST['category'] ?? 'salgado';
      if (!in_array($category, ['doce', 'salgado', 'bebida'], true)) {
        $category = 'salgado'; // fallback
      }

      if ($name && $price > 0) {
        // INSERT seguro com instrução preparada
        $stmt = $pdo->prepare("
          INSERT INTO products (name, price, image_url, category)
          VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $price, $image_url ?: null, $category]);
        $ok = 'Produto cadastrado com sucesso!';
      } else {
        $err = 'Preencha nome e preço válidos.';
      }

      /* ------------------ EXCLUIR PRODUTO ------------------
         Aqui não bloqueamos se o produto já estiver em vendas.
         Por quê o histórico não quebra?
         - O nome do produto fica "congelado" em sale_items.product_name.
         - A FK sale_items(product_id) está ON DELETE SET NULL.
      ------------------------------------------------------*/
    } elseif ($action === 'delete') {
      $pid = (int) ($_POST['product_id'] ?? 0);

      if ($pid > 0) {
        try {
          $del = $pdo->prepare("DELETE FROM products WHERE id = ?");
          $del->execute([$pid]);

          if ($del->rowCount() > 0) {
            $ok = 'Produto excluído com sucesso!';
          } else {
            $err = 'Produto não encontrado ou já removido.';
          }
        } catch (Exception $e) {
          // Se a FK não estiver com ON DELETE SET NULL, o MySQL pode barrar a exclusão.
          // Mostramos a mensagem para depuração.
          $err = 'Erro ao excluir: ' . $e->getMessage();
        }
      } else {
        $err = 'ID de produto inválido.';
      }
    }
  }
}

/* -------- LISTAGEM PARA A TABELA --------
   Busca todos os produtos para exibir no grid da direita (ordem decrescente por id).
-----------------------------------------*/
$products = $pdo->query("
  SELECT id, name, price, category
  FROM products
  ORDER BY id DESC
")->fetchAll();
?>

<?php include __DIR__ . '/../../app/includes/header.php'; ?>
<h2 class="mb-3">Admin — Gerenciar Produtos</h2>

<?php if ($err): ?>
  <!-- Alerta de erro (se houver) -->
  <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>
<?php if ($ok): ?>
  <!-- Alerta de sucesso (se houver) -->
  <div class="alert alert-success"><?php echo htmlspecialchars($ok); ?></div>
<?php endif; ?>

<div class="row g-3">
  <!-- ================== COLUNA ESQUERDA: FORM DE CADASTRO ================== -->
  <div class="col-md-6">
    <div class="card card-elevated">
      <div class="card-body">
        <h5 class="mb-3">Cadastrar novo produto</h5>

        <!-- O form envia action=create e o token CSRF -->
        <form method="post" class="vstack gap-3">
          <input type="hidden" name="action" value="create">
          <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">

          <div>
            <label class="form-label">Nome</label>
            <input class="form-control" name="name" required>
          </div>

          <div>
            <label class="form-label">Preço (ponto para decimais)</label>
            <input class="form-control" name="price" type="number" step="0.01" min="0.01" required>
          </div>

          <div>
            <label class="form-label">URL da imagem (opcional)</label>
            <input class="form-control" name="image_url" type="url" placeholder="https://...">
          </div>

          <div>
            <label class="form-label">Categoria</label>
            <select name="category" class="form-select" required>
              <option value="salgado">Salgado</option>
              <option value="doce">Doce</option>
              <option value="bebida">Bebida</option>
            </select>
          </div>

          <button class="btn btn-brand">Salvar produto</button>
        </form>
      </div>
    </div>
  </div>

  <!-- ================== COLUNA DIREITA: TABELA DE PRODUTOS ================== -->
  <div class="col-md-6">
    <div class="card card-elevated">
      <div class="card-body">
        <h5 class="mb-3">Produtos cadastrados</h5>

        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead class="table-brand">
              <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Categoria</th>
                <th class="text-end">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td><?php echo (int) $p['id']; ?></td>
                  <td><?php echo htmlspecialchars($p['name']); ?></td>
                  <td><?php echo money_br($p['price']); ?></td>
                  <td><?php echo ucfirst($p['category']); ?></td>

                  <td class="text-end">                    
                    <!-- Form de exclusão: envia action=delete, csrf e o id do produto -->
                    <form method="post" class="d-inline"
                      onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                      <input type="hidden" name="product_id" value="<?php echo (int) $p['id']; ?>">
                      <button class="btn btn-sm btn-outline-danger rounded-pill">Excluir</button>
                    </form>
                  </td>
                  
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Observação importante: por que o histórico não some após excluir -->
        <p class="small text-muted mb-0">
          Ao excluir um produto, o histórico de vendas permanece, pois o nome fica salvo em
          <code>sale_items.product_name</code>.
        </p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../app/includes/footer.php'; ?>