<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/*ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);*/

include_once './config/connessione.php';

// Recupero dati dal session se errori
$user = $_SESSION['walkin_user'] ?? [];
$error = $_SESSION['walkin_errors'] ?? [];
$message = $_SESSION['walkin_message'] ?? '';
$today = date('Y-m-d');

// Pulisco session
unset($_SESSION['walkin_user'], $_SESSION['walkin_errors'], $_SESSION['walkin_message']);

?>


<div id='contenitore' class='container-container-fluid'>
<div class="row ">
<?php include './includes/sidebarL.php'; ?>
<div id="areaCentrale" class="col-6 container-fluid">
<?= htmlspecialchars($message ?? '') ?>
<table class="table table-success table-striped table-hover">
<form action="index.php?page=walkIn" method="POST">

<table class="table table-success table-striped table-hover">

<tr>
<td>
Prenotazione:
<input type="number" name="prenotazione"
value="<?= htmlspecialchars($user['prenotazione'] ?? '') ?>">
<span class="text-danger"><?= $error['prenotazione'] ?? '' ?></span>
</td>
</tr>

<tr>
<td>
Cognome:
<input type="text" name="cognome"
value="<?= htmlspecialchars($user['cognome'] ?? '') ?>">
<span class="text-danger"><?= $error['cognome'] ?? '' ?></span>

Nome:
<input type="text" name="nome"
value="<?= htmlspecialchars($user['nome'] ?? '') ?>">
<span class="text-danger"><?= $error['nome'] ?? '' ?></span>
</td>
</tr>

<tr>
<td>
Camera:
<input type="number" name="camera"
value="<?= htmlspecialchars($user['camera'] ?? '') ?>">
<span class="text-danger"><?= $error['camera'] ?? '' ?></span>

Adulti:
<input type="number" name="adulti"
value="<?= htmlspecialchars($user['adulti'] ?? '') ?>">
<span class="text-danger"><?= $error['adulti'] ?? '' ?></span>
</td>
</tr>

<tr>
<td>
Periodo dal:
<input type="date" name="periodoIn"
value="<?= htmlspecialchars($user['periodoIn'] ?? $today) ?>"
min="<?= htmlspecialchars($today) ?>"
max="<?= htmlspecialchars($today) ?>">
<span class="text-danger"><?= $error['periodoIn'] ?? '' ?></span>

Periodo al:
<input type="date" name="periodoOut"
value="<?= htmlspecialchars($user['periodoOut'] ?? '') ?>">
<span class="text-danger"><?= $error['periodoOut'] ?? '' ?></span>
</td>
</tr>

<tr>
<td>
Tariffa:
<input type="number" name="tariffa"
value="<?= htmlspecialchars($user['tariffa'] ?? '') ?>">
<span class="text-danger"><?= $error['tariffa'] ?? '' ?></span>
</td>
</tr>

<tr>
<td>
<input type="submit" name="invia" value="Check-in" class="btn btn-success">
</td>
</tr>

</table>
</form>
</table>
</div>
<?php include './includes/sidebarR.php'; ?>
</div>
</div>
