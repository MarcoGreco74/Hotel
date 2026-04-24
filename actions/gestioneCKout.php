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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . 'index.php?page=listaPartenze');
    exit;
}

$camera = isset($_POST['camCKout']) ? (int) $_POST['camCKout'] : 0;
$tipoDoc = trim((string) ($_POST['tipoDoc'] ?? ''));

if ($camera <= 0) {
    $_SESSION['listaPartenze_error'] = 'Camera non valida per il check-out.';
    header('Location: ' . SITE_URL . 'index.php?page=listaPartenze');
    exit;
}

if ($tipoDoc === '') {
    $_SESSION['listaPartenze_error'] = 'Seleziona il tipo di documento fiscale prima di effettuare il check-out.';
    header('Location: ' . SITE_URL . 'index.php?page=listaPartenze');
    exit;
}

try {
    $pdo->beginTransaction();

    $sqlStay = "SELECT id_prenotazione, giorno_in, giorno_out, tariffa
                FROM in_home
                WHERE id_camera = :id_camera
                LIMIT 1";
    $stmtStay = $pdo->prepare($sqlStay);
    $stmtStay->execute([':id_camera' => $camera]);
    $stay = $stmtStay->fetch();

    if (!$stay) {
        throw new RuntimeException('Nessun soggiorno trovato per la camera selezionata.');
    }

    $normalizedTipoDoc = mb_strtolower($tipoDoc);

    $sqlTipoDoc = "SELECT id_tipoDocumento
                   FROM documento_tipo
                   WHERE LOWER(nome_tipo) = :nome_tipo
                   LIMIT 1";
    $stmtTipoDoc = $pdo->prepare($sqlTipoDoc);
    $stmtTipoDoc->execute([':nome_tipo' => $normalizedTipoDoc]);
    $documentoTipoId = $stmtTipoDoc->fetchColumn();

    if (!$documentoTipoId) {
        throw new RuntimeException('Tipo documento fiscale non valido.');
    }

    $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
    if ($userId <= 0 && !empty($_SESSION['user'])) {
        $sqlUser = "SELECT id_utente FROM utente WHERE username = :username LIMIT 1";
        $stmtUser = $pdo->prepare($sqlUser);
        $stmtUser->execute([':username' => $_SESSION['user']]);
        $userId = (int) $stmtUser->fetchColumn();
    }

    if ($userId <= 0) {
        throw new RuntimeException('Utente non valido per l\'emissione del documento fiscale.');
    }

    $idTariffa = resolveTariffaIdForCamera($pdo, $camera, $stay['giorno_in'], $stay['tariffa']);

    if (!$idTariffa) {
        throw new RuntimeException('Tariffa fiscale non trovata per la camera selezionata.');
    }

    $sqlDocumento = "INSERT INTO documento_fiscale
                     (id_tipoDocumento, data_documento, id_utente, id_camera, id_tariffa)
                     VALUES (:id_tipoDocumento, CURDATE(), :id_utente, :id_camera, :id_tariffa)";
    $stmtDocumento = $pdo->prepare($sqlDocumento);
    $stmtDocumento->execute([
        ':id_tipoDocumento' => $documentoTipoId,
        ':id_utente' => $userId,
        ':id_camera' => $camera,
        ':id_tariffa' => $idTariffa,
    ]);

    $sqlDeleteStay = "DELETE FROM in_home WHERE id_camera = :id_camera";
    $stmtDeleteStay = $pdo->prepare($sqlDeleteStay);
    $stmtDeleteStay->execute([':id_camera' => $camera]);

    $sqlDeleteOccupancy = "DELETE FROM camere_occupate
                           WHERE id_camOccupata = :id_camera
                             AND day_in = :day_in
                             AND day_out = :day_out
                           LIMIT 1";
    $stmtDeleteOccupancy = $pdo->prepare($sqlDeleteOccupancy);
    $stmtDeleteOccupancy->execute([
        ':id_camera' => $camera,
        ':day_in' => $stay['giorno_in'],
        ':day_out' => $stay['giorno_out'],
    ]);

    syncCameraAvailability($pdo, $camera);

    $pdo->commit();

    $_SESSION['listaPartenze_message'] = ucfirst($normalizedTipoDoc) . ' emessa e check-out effettuato correttamente.';
    header('Location: ' . SITE_URL . 'index.php?page=listaPartenze');
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['listaPartenze_error'] = $e->getMessage();
    header('Location: ' . SITE_URL . 'index.php?page=listaPartenze');
    exit;
}
