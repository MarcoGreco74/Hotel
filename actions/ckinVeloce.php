<?php
define('ACCESS_ALLOWED', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/connessione.php';
require_once __DIR__ . '/../includes/functions.php';

$requiredSessionKeys = [
    'prenotazione',
    'camera',
    'cognome',
    'nome',
    'periodoIn',
    'periodoOut',
    'adulti',
    'tariffa',
];

foreach ($requiredSessionKeys as $key) {
    if (!isset($_SESSION[$key])) {
        $_SESSION['listaArrivi_error'] = 'Dati check-in mancanti.';
        header('Location: ' . SITE_URL . 'index.php?page=listaArrivi');
        exit;
    }
}

$preno = (int) $_SESSION['prenotazione'];
$camera = (int) $_SESSION['camera'];
$cognome = (string) $_SESSION['cognome'];
$nome = (string) $_SESSION['nome'];
$periodoIn = (string) $_SESSION['periodoIn'];
$periodoOut = (string) $_SESSION['periodoOut'];
$pax = (int) $_SESSION['adulti'];
$tariffa = (int) $_SESSION['tariffa'];

$today = date('Y-m-d');
if ($periodoIn !== $today) {
    $_SESSION['listaArrivi_error'] = 'Data check-in non valida.';
    header('Location: ' . SITE_URL . 'index.php?page=listaArrivi');
    exit;
}

try {
    $pdo->beginTransaction();

    $sqlExistingStay = "SELECT COUNT(*) FROM in_home WHERE id_prenotazione = :id_prenotazione";
    $stmtExistingStay = $pdo->prepare($sqlExistingStay);
    $stmtExistingStay->execute([':id_prenotazione' => $preno]);

    if ((int) $stmtExistingStay->fetchColumn() > 0) {
        throw new RuntimeException('Prenotazione gia in casa.');
    }

    $sqlInsertStay = "INSERT INTO in_home (id_prenotazione, cognome, nome, pax, id_camera, giorno_in, giorno_out, tariffa)
                      VALUES (:id_prenotazione, :cognome, :nome, :pax, :id_camera, :giorno_in, :giorno_out, :tariffa)";
    $stmtInsertStay = $pdo->prepare($sqlInsertStay);
    $stmtInsertStay->execute([
        ':id_prenotazione' => $preno,
        ':cognome' => $cognome,
        ':nome' => $nome,
        ':pax' => $pax,
        ':id_camera' => $camera,
        ':giorno_in' => $periodoIn,
        ':giorno_out' => $periodoOut,
        ':tariffa' => $tariffa,
    ]);

    $sqlUpdatePreno = "UPDATE preno SET checked = 1 WHERE id_prenotazione = :id_prenotazione";
    $stmtUpdatePreno = $pdo->prepare($sqlUpdatePreno);
    $stmtUpdatePreno->execute([':id_prenotazione' => $preno]);

    syncCameraAvailability($pdo, $camera);

    $pdo->commit();

    $_SESSION['listaArrivi_message'] = 'Check-in effettuato correttamente.';
    header('Location: ' . SITE_URL . 'index.php?page=listaArrivi');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['listaArrivi_error'] = $e->getMessage();
    header('Location: ' . SITE_URL . 'index.php?page=listaArrivi');
    exit;
}
