<?php
require_once __DIR__ . '/../app/config.php'; // carrega helpers (redirect, base_href) e garante que a sessão foi iniciada

// Encerra completamente a sessão atual (remove dados do lado do servidor e o id de sessão)
session_destroy();

// Cria uma nova sessão “limpa” para conseguirmos definir uma mensagem flash
session_start();

// Mensagem de uma vez só que será exibida no próximo load (em header.php)
$_SESSION['flash'] = 'Você saiu da sua conta.';

// Redireciona para a página de login
redirect('login.php');
