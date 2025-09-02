<?php
require_once __DIR__ . '/../app/config.php'; // carrega conexão ($pdo), sessão e helpers (redirect, is_logged_in, base_href, etc.)

// Se já estiver logado, não faz sentido ver a tela de login: redireciona para a home
if (is_logged_in()) redirect('index.php');

$err = ''; // variável para mensagens de erro a serem exibidas no formulário

// Se o formulário foi enviado (método POST), tenta autenticar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Captura os campos; trim remove espaços laterais do e-mail
  $email    = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  // Validação mínima: ambos precisam estar preenchidos
  if ($email && $password) {
    // Busca o usuário pelo e-mail (prepared statement protege contra SQL injection)
    $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch(); // array associativo (configurado em config.php)

    // Confere a senha informada com o hash salvo usando password_verify
    if ($u && password_verify($password, $u['password_hash'])) {
      // Monta os dados essenciais do usuário na sessão
      $_SESSION['user'] = [
        'id'    => $u['id'],
        'name'  => $u['name'],
        'email' => $u['email'],
        'role'  => $u['role'] // 'user' ou 'admin'
      ];

      // Mensagem flash exibida uma única vez após o redirect
      $_SESSION['flash'] = 'Login realizado com sucesso!';
      redirect('index.php'); // Pós-login, manda para a página inicial
    } else {
      // E-mail não encontrado ou senha incorreta
      $err = 'Credenciais inválidas.';
    }
  } else {
    // Algum campo vazio
    $err = 'Preencha e-mail e senha.';
  }
}
?>

<?php include __DIR__ . '/../app/includes/header.php'; // navbar e início do <main> ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card card-elevated">
      <div class="card-body">
        <h3 class="mb-3">Entrar</h3>

        <?php if ($err): ?>
          <!-- Alerta de erro (usa htmlspecialchars para evitar XSS ao imprimir mensagens) -->
          <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>

        <!-- Formulário de login: envia por POST para esta mesma página -->
        <form method="post" class="vstack gap-3">
          <div>
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control form-control-lg" required>
          </div>

          <div>
            <label class="form-label">Senha</label>
            <input type="password" name="password" class="form-control form-control-lg" required>
          </div>

          <button class="btn btn-brand">Entrar</button>
        </form>

       
        <p class="mt-3 text-muted small">
          
          Admin: <code>admin@exemplo.com</code> / <code>admin123</code>
        </p>

        <!-- Link para a tela de registro -->
        <p class="mt-2">
          Não tem conta? <a href="<?php echo base_href('register.php'); ?>">Criar conta</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../app/includes/footer.php'; // scripts do Bootstrap e fechamento do </main></body></html> ?>
