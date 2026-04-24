<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ACCESS_ALLOWED', true);

// CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Routing
$page = $_GET['page'] ?? 'sezioneAccess';

$protectedPages = [
    'home',
    'areaChiusura',
    'areaCKin',
    'areaPreno',
    'arriviFuturi',
    'listaArrivi',
    'listaINcasa',
    'listaPartenze',
    'listaPreno',
    'walkIn',
];

$publicPages = [
    'sezioneAccess',
    'sezioneRegister'
];

$allowedPages = array_merge($protectedPages, $publicPages);

// Pagina non valida → errore
if (!in_array($page, $allowedPages, true)) {
    $page = 'errorPage';
}

// Controllo login
$is_logged = isset($_SESSION['user']);

if (!$is_logged && in_array($page, $protectedPages, true)) {
    header("Location: index.php?page=sezioneAccess");
    exit;
}

// Include base
require __DIR__ . '/config/connessione.php';
require __DIR__ . '/includes/functions.php';

require __DIR__ . '/includes/auth.php';

$error = null;

// LOGIN HANDLER
if ($page === 'sezioneAccess' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = handleLogin($pdo);
}

// WALKIN HANDLER
if ($page === 'walkIn' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/actions/convalidaWalkIn.php';
}

// Layout
require __DIR__ . '/includes/header.php';

// Navbar solo se loggato
if ($is_logged) {
    require __DIR__ . '/includes/navbar.php';
}

// Contenuto pagina
require __DIR__ . '/pages/' . $page . '.php';

require __DIR__ . '/includes/footer.php';

?>
