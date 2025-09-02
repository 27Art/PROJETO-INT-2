<?php ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lanchonete Escolar</title>

  <!-- Bootstrap CSS (CDN) para layout e componentes prontos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Tema próprio do projeto. base_href() ajusta o caminho relativo a partir de /public/... -->
  <link href="<?php echo base_href('assets/theme.css'); ?>" rel="stylesheet" />
</head>

<body>
  <!--Navegação -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-brand fixed-top shadow-sm">
    <div class="container">
      <!-- Logo/título que volta para a página inicial -->
      <a class="navbar-brand fw-bold" href="<?php echo base_href('index.php'); ?>">🍔 Lanchonete Escolar</a>


      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>


      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

          <!-- Links sempre visíveis -->
          <li class="nav-item"><a class="nav-link" href="<?php echo base_href('index.php'); ?>">Início</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo base_href('cart/cart.php'); ?>">Carrinho</a></li>

          <?php if (is_logged_in()): // se houver usuário logado, mostra "Histórico" ?>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_href('sales/vendas.php'); ?>">Histórico</a>
            </li>
          <?php endif; ?>

          <?php if (is_admin()): // se o usuário logado for administrador, mostra o menu "Admin" ?>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_href('admin/admin.php'); ?>">Admin</a>
            </li>
          <?php endif; ?>
        </ul>


        <ul class="navbar-nav">
          <?php if (is_logged_in()): // quando logado, mostra saudação e botão "Sair" ?>
            <li class="nav-item">
              <span class="navbar-text me-3">
                Olá, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!
                <!-- htmlspecialchars evita XSS ao imprimir o nome -->
              </span>
            </li>
            <li class="nav-item">
              <a class="btn btn-outline-light btn-sm rounded-pill" href="<?php echo base_href('logout.php'); ?>">Sair</a>
            </li>
          <?php else: // quando NÃO logado, mostra botão "Entrar" ?>
            <li class="nav-item">
              <a class="btn btn-outline-light btn-sm rounded-pill" href="<?php echo base_href('login.php'); ?>">Entrar</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>


  <main class="container py-4">
    <?php
    // Mensagem "flash" (uma única vez) guardada em $_SESSION['flash']
    // Usado para avisos rápidos (login ok, compra finalizada, etc.)
    if (!empty($_SESSION['flash'])): ?>
      <div class="alert alert-info shadow-sm">
        <?php
        echo htmlspecialchars($_SESSION['flash']); // imprime o texto com segurança
        unset($_SESSION['flash']);                 // remove para não repetir no próximo reload
        ?>
      </div>
    <?php endif; ?>