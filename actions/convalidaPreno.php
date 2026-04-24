<?php
if (!defined('ACCESS_ALLOWED')) {
    define('ACCESS_ALLOWED', true);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$user = [
    'prenotazione' => '',
    'cognome' => '',
    'nome' => '',
    'camera' => '',
    'adulti' => '',
    'periodoIn' => '',
    'periodoOut' => '',
    'tariffa' => '',
];

$error = [
    'prenotazione' => '',
    'cognome' => '',
    'nome' => '',
    'camera' => '',
    'adulti' => '',
    'periodoIn' => '',
    'periodoOut' => '',
    'tariffa' => '',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . 'index.php?page=areaPreno');
    exit;
}

$user['prenotazione'] = filter_input(INPUT_POST, 'prenotazione', FILTER_SANITIZE_NUMBER_INT);
$user['nome'] = trim((string) filter_input(INPUT_POST, 'nome'));
$user['cognome'] = trim((string) filter_input(INPUT_POST, 'cognome'));
$user['camera'] = filter_input(INPUT_POST, 'camera', FILTER_SANITIZE_NUMBER_INT);
$user['adulti'] = filter_input(INPUT_POST, 'adulti', FILTER_SANITIZE_NUMBER_INT);
$user['tariffa'] = filter_input(INPUT_POST, 'tariffa', FILTER_SANITIZE_NUMBER_INT);

$timeIn = strtotime($_POST['periodoIn'] ?? '');
$timeOut = strtotime($_POST['periodoOut'] ?? '');
$user['periodoIn'] = $timeIn ? date('Y-m-d', $timeIn) : '';
$user['periodoOut'] = $timeOut ? date('Y-m-d', $timeOut) : '';

$error['nome'] = convalidaTesto($user['nome'], 2, 30) ? '' : 'Lunghezza nome non valida : minimo 2 e massimo 30 caratteri<br>';
$error['cognome'] = convalidaTesto($user['cognome'], 2, 30) ? '' : 'Lunghezza cognome non valida : minimo 2 e massimo 30 caratteri<br>';
$error['camera'] = convalidaNumeri($user['camera'], 1, 60) ? '' : 'Camera inesistente<br>';
$error['adulti'] = convalidaNumeri($user['adulti'], 1, 4) ? '' : 'Numero adulti non consentito, minimo 1 e massimo 4<br>';

$nowDate = date('Y-m-d');
$error['periodoIn'] = ($user['periodoIn'] >= $nowDate) ? '' : 'Data non corretta';
$error['periodoOut'] = ($user['periodoOut'] > $user['periodoIn']) ? '' : 'Data non corretta';
$error['tariffa'] = $user['tariffa'] ? '' : 'Inserire tariffa';

$invalid = implode($error);

if ($invalid) {
    $_SESSION['areaPreno_message'] = 'Correggi i seguenti errori:';
    $_SESSION['areaPreno_user'] = $user;
    $_SESSION['areaPreno_error'] = $error;

    header('Location: ' . SITE_URL . 'index.php?page=areaPreno');
    exit;
}

$_SESSION['prenotazione'] = $user['prenotazione'];
$_SESSION['camera'] = $user['camera'];
$_SESSION['cognome'] = $user['cognome'];
$_SESSION['nome'] = $user['nome'];
$_SESSION['periodoIn'] = $user['periodoIn'];
$_SESSION['periodoOut'] = $user['periodoOut'];
$_SESSION['adulti'] = $user['adulti'];
$_SESSION['tariffa'] = $user['tariffa'];

header('Location: ' . SITE_URL . 'actions/inserisciPreno.php');
exit;
