<?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/

$message = $_SESSION['areaPreno_message'] ?? '';
$user = $_SESSION['areaPreno_user'] ?? [
    'prenotazione' => '',
    'cognome' => '',
    'nome' => '',
    'camera' => '',
    'adulti' => '',
    'periodoIn' => '',
    'periodoOut' => '',
    'tariffa' => '',
];
$error = $_SESSION['areaPreno_error'] ?? [
    'prenotazione' => '',
    'cognome' => '',
    'nome' => '',
    'camera' => '',
    'adulti' => '',
    'periodoIn' => '',
    'periodoOut' => '',
    'tariffa' => '',
];

unset($_SESSION['areaPreno_message'], $_SESSION['areaPreno_user'], $_SESSION['areaPreno_error']);
?>

<div id='contenitore' class='container-container-fluid'>
<div class="row">
<?php include __DIR__ . '/../includes/sidebarL.php'; ?>
<div id="areaCentrale" class="col-6 container-fluid">
<?= $message ?>
<table class="table table-success table-striped table-hover">
<form action="<?= SITE_URL ?>actions/convalidaPreno.php" method='POST'>
<tr><td>Prenotazione : <input type="number" name="prenotazione" value="<?= $user['prenotazione'] ?? '' ?>">
<span><?= $error['prenotazione'] ?? '' ?></span></td></tr>
<tr><td>Cognome :<input type="text" name="cognome" value="<?= htmlspecialchars($user['cognome'] ?? '') ?>">
<span><?= $error['cognome'] ?? '' ?></span>
Nome :<input type="text" name="nome" value="<?= htmlspecialchars($user['nome'] ?? '') ?>">
<span><?= $error['nome'] ?? '' ?></span></td></tr>
<tr><td>Camera :<input type="number" name="camera" value="<?= $user['camera'] ?? '' ?>">
<span><?= $error['camera'] ?? '' ?></span>
Adulti:<input type="number" name="adulti" value="<?= $user['adulti'] ?? '' ?>">
<span><?= $error['adulti'] ?? '' ?></span></td></tr>
<tr><td>Periodo-dal : <input type="date" name="periodoIn" value="<?= $user['periodoIn'] ?? '' ?>">
<span><?= $error['periodoIn'] ?? '' ?></span>
Periodo-al :<input type="date" name="periodoOut" value="<?= $user['periodoOut'] ?? '' ?>">
<span><?= $error['periodoOut'] ?? '' ?></span></td></tr>
<tr><td>Tariffa :<input type="number" name="tariffa" value="<?= $user['tariffa'] ?? '' ?>">
<span><?= $error['tariffa'] ?? '' ?></span></td></tr>
<tr><td><input type="submit" name="invia" value="Crea prenotazione"></td></tr>
</form>
</table>
</div>
<?php include __DIR__ . '/../includes/sidebarR.php'; ?>
</div>
</div>
