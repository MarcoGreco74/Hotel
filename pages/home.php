<?php
if (!defined('ACCESS_ALLOWED')) die('Accesso diretto non consentito');
/*ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);*/
include_once __DIR__ . '/../config/connessione.php';
?>

<div id='contenitore' class='container-container-fluid'>
<div class="row">
<?php include_once __DIR__ . '/../includes/sidebarL.php'; ?>
<?php include_once __DIR__ . '/../includes/areaCentrale.php'; ?>
<?php include_once __DIR__ . '/../includes/sidebarR.php'; ?>
</div>
</div>
