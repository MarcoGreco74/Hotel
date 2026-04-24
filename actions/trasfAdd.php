<?php
define('ACCESS_ALLOWED', true);
session_start();

if (!isset($_SESSION['user'])) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'Sessione scaduta']);
    exit;
}

require_once __DIR__ . '/../config/connessione.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $camera = isset($_POST['id_camera']) ? (int) $_POST['id_camera'] : null;
    $id = isset($_POST['id']) ? (int) $_POST['id'] : null;

    if (!$camera || !$id) {
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode(['error' => 'Parametri mancanti']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $sqlAddebito = "SELECT id, id_camera, data
                        FROM tabella_addebiti
                        WHERE id = :id
                        FOR UPDATE";
        $stmtAddebito = $pdo->prepare($sqlAddebito);
        $stmtAddebito->execute([':id' => $id]);
        $addebito = $stmtAddebito->fetch(PDO::FETCH_ASSOC);

        if (!$addebito) {
            throw new RuntimeException('Addebito non trovato.');
        }

        $currentCamera = (int) $addebito['id_camera'];
        if ($currentCamera === $camera) {
            throw new RuntimeException('Seleziona una camera diversa da quella attuale.');
        }

        $targetStay = getCurrentStayByCamera($pdo, $camera);
        if (!$targetStay) {
            throw new RuntimeException('La camera di destinazione deve essere occupata.');
        }

        $addebitoDate = (string) $addebito['data'];
        if ($addebitoDate < $targetStay['giorno_in'] || $addebitoDate > $targetStay['giorno_out']) {
            throw new RuntimeException('La data dell\'addebito non rientra nel soggiorno della camera di destinazione.');
        }

        $sqlUpdate = "UPDATE tabella_addebiti SET id_camera = :id_camera WHERE id = :id";
        $stmtUpdate = $pdo->prepare($sqlUpdate);
        $stmtUpdate->execute([
            ':id_camera' => $camera,
            ':id' => $id,
        ]);

        $pdo->commit();

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Trasferimento effettuato correttamente.',
        ]);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }
}
