<?php
// -------------------------------
// CONFIGURAÇÃO DO BANCO (MySQL)
// -------------------------------
$DB_HOST = '127.0.0.1';   // endereço do servidor MySQL 
$DB_NAME = 'lanchonete';  // nome do banco de dados
$DB_USER = 'root';        // usuário do MySQL
$DB_PASS = '';            // senha do MySQL 

// Cria a conexão PDO com o MySQL.
// - charset=utf8mb4: aceita emojis e todos os caracteres Unicode.
// - ERRMODE_EXCEPTION: erros do PDO viram exceções (mais fácil de tratar).
// - DEFAULT_FETCH_MODE=FETCH_ASSOC: SELECT retorna arrays associativos (['coluna' => valor]).
try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    // Se falhar a conexão, encerra a execução e mostra a mensagem de erro.
    die("Erro de conexão: " . $e->getMessage());
}

// -------------------------------
// SESSÃO
// -------------------------------
// Inicia a sessão apenas se ainda não tiver sido iniciada,
// para poder guardar dados de login, mensagens "flash", etc.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -------------------------------
// HELPERS DE AUTENTICAÇÃO
// -------------------------------

// Retorna true se existe um usuário na sessão (ou seja, está logado).
function is_logged_in()
{
    return isset($_SESSION['user']);
}

// Retorna true se o usuário logado tem papel 'admin'.
function is_admin()
{
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

// -------------------------------
// FORMATAÇÃO
// -------------------------------

// Formata número como moeda brasileira. Ex.: 1234.5 -> "R$ 1.234,50"
function money_br($v)
{
    return 'R$ ' . number_format((float) $v, 2, ',', '.');
}

// -------------------------------
// ROTAS RELATIVAS A PARTIR DE /public
// -------------------------------
// Gera um caminho relativo correto, independente se o arquivo atual
// está em /public/, /public/cart/, /public/admin/, etc.
// Ex.: de /public/cart/cart.php -> base_href('login.php') = "../login.php"
function base_href($path = '')
{
    $script = $_SERVER['SCRIPT_NAME'] ?? ''; // caminho do script atual (ex.: /meuapp/public/cart/cart.php)
    $needle = '/public/';
    $pos = strpos($script, $needle);
    $depth = 0;

    if ($pos !== false) {
        // Parte após "/public/" (ex.: "cart/cart.php")
        $rest = substr($script, $pos + strlen($needle));
        // Conta quantas pastas há depois de /public/ (nº de barras "/")
        $depth = substr_count($rest, '/'); // "cart/cart.php" -> 1
    }

    // Sobe 'depth' níveis com "../"
    $prefix = str_repeat('../', $depth);

    // Junta com o caminho pedido, removendo "/" inicial para evitar "//"
    return $prefix . ltrim($path, '/');
}

// -------------------------------
// REDIRECIONAMENTO
// -------------------------------
// Faz redirect para uma rota (usando base_href para montar o caminho)
// e encerra o script logo em seguida.
function redirect($url)
{
    header('Location: ' . base_href($url));
    exit; // evita que o restante do script execute após o redirect
}
?>
