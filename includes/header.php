<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';

if (!defined('ACCESS_ALLOWED')) {
    die('Accesso diretto non consentito');
}

// Titolo della pagina
$page_title = isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME;

// Meta description
$page_description = isset($page_description) ? $page_description : 'Descrizione default dell\'azienda';

// Immagine Open Graph
$page_image = isset($page_image) ? $page_image : SITE_URL . 'assets/img/og-default.jpg';

$hide_navbar = true;
?>

<head>

    <!---favicon---->
    <link rel="icon" href="../assets/media/Logo.png" sizes="32x32" />
    <link rel="icon" href="./assets/media/Logo.png" sizes="192x192" />
    <link rel="apple-touch-icon" href="./assets/media/Logo.png" />
    <meta name="msapplication-TileImage" content="" />
    <!-------->

    <meta charset="<?= CHARSET ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($page_image) ?>">
    <meta property="og:type" content="website">

    <!-- Bootstrap JS - Load early for Collapse -->
    <script src="<?= SITE_URL ?>assets/plugins/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    
    <!-- Definisco variabili JS globali -->
    <script>
        window.SITE_URL = '<?= SITE_URL ?>';
    </script>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/plugins/bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/gestionaleCSS.css">

    <?php
    // Carica il CSS specifico solo se la pagina esiste nella cartella css
    if (isset($page) && file_exists(__DIR__ . "/../assets/css/$page.css")): ?>
        <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/<?= $page ?>.css">
    <?php endif; ?>
</head>

<body data-page="<?= htmlspecialchars($page) ?>">
    
<!--Per nascondere navbar nelle pagine di login e register -->
    <?php if (empty($hide_navbar)): ?>
        <header>
            <?php require_once __DIR__ . '/navbar.php'; ?>
        </header>
    <?php endif; ?>

    <main>