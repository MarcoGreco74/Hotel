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
        $_SESSION['listaPreno_error'] = 'Dati modifica mancanti. Riprova dalla lista prenotazioni.';
        header('Location: ' . SITE_URL . 'index.php?page=listaPreno');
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

$redirectQuery = http_build_query([
    'id_prenotazione' => $preno,
    'cognome' => $cognome,
    'nome' => $nome,
    'id_camera' => $camera,
    'pax' => $pax,
    'giorno_in' => $periodoIn,
    'giorno_out' => $periodoOut,
    'tariffa' => $tariffa,
]);

try {
    $pdo->beginTransaction();

    $sqlPreno = "SELECT id_prenotazione, id_camera, giorno_in, giorno_out
                 FROM preno
                 WHERE id_prenotazione = :id_prenotazione AND checked = 0
                 FOR UPDATE";
    $stmtPreno = $pdo->prepare($sqlPreno);
    $stmtPreno->execute([':id_prenotazione' => $preno]);
    $prenotazione = $stmtPreno->fetch();

    if (!$prenotazione) {
        throw new RuntimeException('Prenotazione non trovata o gia processata.');
    }

    $oldCamera = (int) $prenotazione['id_camera'];
    $oldPeriodoIn = (string) $prenotazione['giorno_in'];
    $oldPeriodoOut = (string) $prenotazione['giorno_out'];

    $sqlDeleteOldOccupancy = "DELETE FROM camere_occupate
                              WHERE id_camOccupata = :id_camOccupata
                                AND day_in = :day_in
                                AND day_out = :day_out
                              LIMIT 1";
    $stmtDeleteOldOccupancy = $pdo->prepare($sqlDeleteOldOccupancy);
    $stmtDeleteOldOccupancy->execute([
        ':id_camOccupata' => $oldCamera,
        ':day_in' => $oldPeriodoIn,
        ':day_out' => $oldPeriodoOut,
    ]);

    if (cameraHasDateConflict($pdo, $camera, $periodoIn, $periodoOut, $preno)) {
        throw new RuntimeException('Camera occupata nel periodo richiesto.');
    }

    $sqlUpdatePreno = "UPDATE preno
                       SET cognome = :cognome,
                           nome = :nome,
                           id_camera = :id_camera,
                           giorno_in = :giorno_in,
                           giorno_out = :giorno_out,
                           tariffa = :tariffa,
                           pax = :pax,
                           checked = :checked
                       WHERE id_prenotazione = :id_prenotazione";
    $stmtUpdatePreno = $pdo->prepare($sqlUpdatePreno);
    $stmtUpdatePreno->execute([
        ':cognome' => $cognome,
        ':nome' => $nome,
        ':id_camera' => $camera,
        ':giorno_in' => $periodoIn,
        ':giorno_out' => $periodoOut,
        ':tariffa' => $tariffa,
        ':pax' => $pax,
        ':checked' => 0,
        ':id_prenotazione' => $preno,
    ]);

    $sqlInsertOccupancy = "INSERT INTO camere_occupate (id_camOccupata, day_in, day_out)
                           VALUES (:id_camOccupata, :day_in, :day_out)";
    $stmtInsertOccupancy = $pdo->prepare($sqlInsertOccupancy);
    $stmtInsertOccupancy->execute([
        ':id_camOccupata' => $camera,
        ':day_in' => $periodoIn,
        ':day_out' => $periodoOut,
    ]);

    $sqlCountOccupancy = "SELECT COUNT(*) FROM camere_occupate WHERE id_camOccupata = :id_camera";
    $stmtCountOccupancy = $pdo->prepare($sqlCountOccupancy);

    $stmtCountOccupancy->execute([':id_camera' => $oldCamera]);
    $oldCameraOccupied = (int) $stmtCountOccupancy->fetchColumn() > 0 ? 1 : 0;

    $stmtCountOccupancy->execute([':id_camera' => $camera]);
    $newCameraOccupied = (int) $stmtCountOccupancy->fetchColumn() > 0 ? 1 : 0;

    $sqlUpdateCamera = "UPDATE camere SET disponibilita = :disponibilita WHERE id_camera = :id_camera";
    $stmtUpdateCamera = $pdo->prepare($sqlUpdateCamera);
    $stmtUpdateCamera->execute([
        ':disponibilita' => $oldCameraOccupied,
        ':id_camera' => $oldCamera,
    ]);
    if ($camera !== $oldCamera) {
        $stmtUpdateCamera->execute([
            ':disponibilita' => $newCameraOccupied,
            ':id_camera' => $camera,
        ]);
    }

    $pdo->commit();

    unset(
        $_SESSION['prenotazione'],
        $_SESSION['camera'],
        $_SESSION['cognome'],
        $_SESSION['nome'],
        $_SESSION['periodoIn'],
        $_SESSION['periodoOut'],
        $_SESSION['adulti'],
        $_SESSION['tariffa']
    );

    $_SESSION['listaPreno_message'] = 'Modifica prenotazione salvata correttamente.';
    header('Location: ' . SITE_URL . 'index.php?page=listaPreno');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['modifica_message'] = $e->getMessage();
    $_SESSION['modifica_message_type'] = 'error';

    header('Location: ' . SITE_URL . 'actions/modificaPreno.php?' . $redirectQuery);
    exit;
}
