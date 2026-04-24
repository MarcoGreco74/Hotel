<?php
if (!defined('ACCESS_ALLOWED')) die('Accesso diretto non consentito');
include_once __DIR__ . '/../config/connessione.php';
?>
<style>
<?php
include_once __DIR__ . '/../assets/css/gestionaleCss.css';
?>
</style>
<div id='contenitore' class='container-container-fluid'>
  <div class="row">
    <?php include_once __DIR__ . '/../includes/sidebarL.php'; ?>
    <?php include_once __DIR__ . '/../includes/areaChiusura.php'; ?>
    <?php include_once __DIR__ . '/../includes/sidebarR.php'; ?>
  </div>
</div>
