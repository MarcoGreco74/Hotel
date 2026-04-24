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
    'cognome',
    'nome',
];

foreach ($requiredSessionKeys as $key) {
    if (!isset($_SESSION[$key])) {
        $_SESSION['listaArrivi_error'] = 'Dati check-in mancanti.';
        header('Location: ' . SITE_URL . 'index.php?page=listaArrivi');
        exit;
    }
}

$preno = (int) $_SESSION['prenotazione'];
$cognome = (string) $_SESSION['cognome'];
$nome = (string) $_SESSION['nome'];

try {
    $pdo->beginTransaction();

    $sqlPreno = "SELECT *
                 FROM preno
                 WHERE id_prenotazione = :id_prenotazione
                   AND cognome = :cognome
                   AND nome = :nome
                   AND checked = 0
                 LIMIT 1";
    $stmtPreno = $pdo->prepare($sqlPreno);
    $stmtPreno->execute([
        ':id_prenotazione' => $preno,
        ':cognome' => $cognome,
        ':nome' => $nome,
    ]);
    $prenotazione = $stmtPreno->fetch();

    if (!$prenotazione) {
        throw new RuntimeException('Prenotazione non trovata.');
    }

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
        ':id_prenotazione' => $prenotazione['id_prenotazione'],
        ':cognome' => $prenotazione['cognome'],
        ':nome' => $prenotazione['nome'],
        ':pax' => $prenotazione['pax'],
        ':id_camera' => $prenotazione['id_camera'],
        ':giorno_in' => $prenotazione['giorno_in'],
        ':giorno_out' => $prenotazione['giorno_out'],
        ':tariffa' => $prenotazione['tariffa'],
    ]);

    $sqlUpdatePreno = "UPDATE preno SET checked = 1 WHERE id_prenotazione = :id_prenotazione";
    $stmtUpdatePreno = $pdo->prepare($sqlUpdatePreno);
    $stmtUpdatePreno->execute([':id_prenotazione' => $preno]);

    syncCameraAvailability($pdo, (int) $prenotazione['id_camera']);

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
