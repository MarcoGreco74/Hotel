<?php
require_once './config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $today = date('Y-m-d');

    $user = [
        'prenotazione' => filter_input(INPUT_POST, 'prenotazione', FILTER_VALIDATE_INT),
        'nome'         => trim($_POST['nome'] ?? ''),
        'cognome'      => trim($_POST['cognome'] ?? ''),
        'camera'       => filter_input(INPUT_POST, 'camera', FILTER_VALIDATE_INT),
        'adulti'       => filter_input(INPUT_POST, 'adulti', FILTER_VALIDATE_INT),
        'tariffa'      => filter_input(INPUT_POST, 'tariffa', FILTER_VALIDATE_INT),
        'periodoIn'    => $_POST['periodoIn'] ?? '',
        'periodoOut'   => $_POST['periodoOut'] ?? '',
    ];

    // VALIDAZIONI
    $error['nome'] = convalidaTesto($user['nome'], 2, 30) ? '' : 'Nome non valido';
    $error['cognome'] = convalidaTesto($user['cognome'], 2, 30) ? '' : 'Cognome non valido';
    $error['camera'] = convalidaNumeri($user['camera'], 1, 60) ? '' : 'Camera non valida';
    $error['adulti'] = convalidaNumeri($user['adulti'], 1, 4) ? '' : 'Adulti non validi';

    if (!$user['periodoIn']) {
        $error['periodoIn'] = 'Data check-in obbligatoria';
    } elseif ($user['periodoIn'] !== $today) {
        $error['periodoIn'] = 'Il walk-in puo avere solo la data di oggi';
    } else {
        $error['periodoIn'] = '';
    }

    $error['periodoOut'] = ($user['periodoOut'] > $user['periodoIn']) ? '' : 'Check-out non valido';

    $error['tariffa'] = $user['tariffa'] ? '' : 'Tariffa obbligatoria';

    // CHECK ERRORI
    $hasErrors = array_filter($error);

    if ($hasErrors) {
        $message = 'Correggi gli errori';
        $_SESSION['walkin_errors'] = $error;
        $_SESSION['walkin_user'] = $user;
        $_SESSION['walkin_message'] = $message;
    } else {

        $_SESSION['walkin'] = $user;

        header('Location: ' . SITE_URL . 'actions/checkedWalkin.php');
        exit;
    }
}

?>
