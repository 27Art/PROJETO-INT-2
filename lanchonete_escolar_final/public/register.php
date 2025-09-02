<?php
require_once __DIR__ . '/../app/config.php'; // carrega conexão $pdo, sessão e helpers (redirect, is_logged_in, base_href)

// Se já estiver logado, não faz sentido registrar outra conta: volta para a home
if (is_logged_in())
  redirect('index.php');

// ---------------- CSRF (proteção contra Cross-Site Request Forgery) ----------------
// Gera um token aleatório e guarda na sessão; ele será enviado oculto no formulário
if (empty($_SESSION['csrf_reg'])) {
  $_SESSION['csrf_reg'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf_reg'];

$err = ''; // mensagem de erro a ser exibida na interface

// Se o formulário foi enviado por POST, processa o cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Confere o token CSRF recebido no POST
  $token = $_POST['csrf'] ?? '';
  if (!hash_equals($_SESSION['csrf_reg'], $token)) {
    $err = 'Token inválido. Recarregue a página.';
  } else {
    // Lê campos do formulário
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validações básicas
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
      $err = 'E-mail inválido.';
    elseif (strlen($password) < 6)
      $err = 'A senha deve ter pelo menos 6 caracteres.';
    else {
      // Verifica se já existe usuário com esse e-mail
      $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
      $stmt->execute([$email]);
      if ($stmt->fetch())
        $err = 'usuario ja existe';
      else {
        // Define nome padrão (parte antes do @) e gera hash seguro da senha
        $name = explode('@', $email)[0] ?: 'Usuario';
        $hash = password_hash($password, PASSWORD_DEFAULT); // usa bcrypt/argon conforme PHP
        $role = 'user'; // garante que novos cadastros são usuários comuns, não admin

        // Insere usuário no banco
        $ins = $pdo->prepare("INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)");
        $ins->execute([$name, $email, $hash, $role]);

        // Mensagem flash e redireciona para login
        $_SESSION['flash'] = 'Cadastro realizado! Faça login para continuar.';
        redirect('login.php');
      }
    }
  }
}
?>

<?php include __DIR__ . '/../app/includes/header.php'; // navbar + abre <main> ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card card-elevated">
      <div class="card-body">
        <h3 class="mb-3">Criar conta</h3>

        <?php if ($err): ?>
          <!-- Mostra erros de validação/autorização com escape para evitar XSS -->
          <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>

        <!-- Formulário de registro: envia para esta mesma página -->
        <form method="post" class="vstack gap-3">
          <!-- Token CSRF oculto para validação no servidor -->
          <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">

          <div>
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control form-control-lg" required>
          </div>

          <div>
            <label class="form-label">Senha</label>
            <input type="password" name="password" class="form-control form-control-lg" required>
          </div>

          <button class="btn btn-brand">Cadastrar</button>
        </form>

        <p class="mt-3 text-muted small">
          Já tem conta? <a href="<?php echo base_href('login.php'); ?>">Entrar</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../app/includes/footer.php'; // fecha <main> e inclui scripts ?>
