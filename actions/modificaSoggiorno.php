<?php
define('ACCESS_ALLOWED', true);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
include_once '../config/connessione.php';
include_once '../includes/functions.php';

try {
    $id_camera = (int) ($_POST['id_camera'] ?? 0);
    $cognome = trim((string) ($_POST['cognome'] ?? ''));
    $nome = trim((string) ($_POST['nome'] ?? ''));

	$giorno_in = $_POST['giorno_in'] ?? null;
    $giorno_out = $_POST['giorno_out'] ?? null;

	if ($id_camera <= 0) {
		throw new Exception("Camera non valida");
	}

	if (!$giorno_in || !$giorno_out) {
		throw new Exception("Date mancanti");
	}

	if ($giorno_out <= $giorno_in) {
		throw new Exception("Data fine deve essere maggiore della data inizio");
	}

	$tariffa = intval($_POST['tariffa']);
    $pax = intval($_POST['pax']);

    $sqlCurrentStay = "SELECT id_prenotazione, cognome, nome, giorno_in, giorno_out, tariffa, pax
                       FROM in_home
                       WHERE id_camera = :id_camera
                       LIMIT 1";
    $stmtCurrentStay = $pdo->prepare($sqlCurrentStay);
    $stmtCurrentStay->execute([':id_camera' => $id_camera]);
    $currentStay = $stmtCurrentStay->fetch();

    if (!$currentStay) {
        throw new Exception("Soggiorno non trovato");
    }

    $idPrenotazione = isset($currentStay['id_prenotazione']) ? (int) $currentStay['id_prenotazione'] : null;

    $sqlCheckInHome = "SELECT 1
                       FROM in_home
                       WHERE id_camera = :id_camera
                         AND giorno_in < :giorno_out
                         AND giorno_out > :giorno_in
                       LIMIT 1";
    $stmtCheckInHome = $pdo->prepare($sqlCheckInHome);
    $stmtCheckInHome->execute([
        ':id_camera' => $id_camera,
        ':giorno_in' => $giorno_in,
        ':giorno_out' => $giorno_out,
    ]);

    $inHomeConflict = $stmtCheckInHome->fetchColumn()
        && !($currentStay['giorno_in'] === $giorno_in && $currentStay['giorno_out'] === $giorno_out);

    if ($inHomeConflict || cameraHasDateConflict($pdo, $id_camera, $giorno_in, $giorno_out, $idPrenotazione)) {
        throw new Exception("Camera occupata nel periodo richiesto");
    }

    $pdo->beginTransaction();

    $sql = "UPDATE in_home
            SET cognome = ?, nome = ?, giorno_in = ?, giorno_out = ?, tariffa = ?, pax = ?
            WHERE id_camera = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cognome, $nome, $giorno_in, $giorno_out, $tariffa, $pax, $id_camera]);

    if ($idPrenotazione !== null && $idPrenotazione > 0) {
        $sqlUpdatePreno = "UPDATE preno
                           SET cognome = :cognome,
                               nome = :nome,
                               giorno_in = :giorno_in,
                               giorno_out = :giorno_out,
                               tariffa = :tariffa,
                               pax = :pax
                           WHERE id_prenotazione = :id_prenotazione";
        $stmtUpdatePreno = $pdo->prepare($sqlUpdatePreno);
        $stmtUpdatePreno->execute([
            ':cognome' => $cognome,
            ':nome' => $nome,
            ':giorno_in' => $giorno_in,
            ':giorno_out' => $giorno_out,
            ':tariffa' => $tariffa,
            ':pax' => $pax,
            ':id_prenotazione' => $idPrenotazione,
        ]);
    }

    replaceOccupancyPeriod($pdo, $id_camera, $currentStay['giorno_in'], $currentStay['giorno_out'], $giorno_in, $giorno_out);
    syncCameraAvailability($pdo, $id_camera);

    $pdo->commit();

    echo json_encode(["success" => true]);
    exit;

} catch(Exception $e){
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
    exit;
}

?>
