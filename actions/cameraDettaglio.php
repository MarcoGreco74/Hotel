<?php
define('ACCESS_ALLOWED', true);
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Sessione scaduta']);
    exit;
}

require_once __DIR__ . '/../config/connessione.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo non consentito']);
    exit;
}

$camera = filter_input(INPUT_POST, 'id_camera', FILTER_VALIDATE_INT);

if (!$camera) {
    http_response_code(400);
    echo json_encode(['error' => 'Camera non valida']);
    exit;
}

try {
    $stay = getCurrentStayByCamera($pdo, $camera);

    if (!$stay) {
        echo json_encode([
            'stay' => null,
            'addebiti' => [],
            'pernottamenti' => [],
            'totAd' => 0,
            'totBB' => 0,
        ]);
        exit;
    }

    $sqlAddebiti = "SELECT ta.id, da.prezzo, da.prodotto, da.reparto, ta.data, ta.quantita
                    FROM tabella_addebiti ta
                    JOIN descrizione_addebito da ON ta.id_addebito = da.id_addebito
                    WHERE ta.id_camera = :id_camera
                      AND ta.data >= :giorno_in
                      AND ta.data <= :giorno_out
                    ORDER BY ta.id ASC";
    $stmtAddebiti = $pdo->prepare($sqlAddebiti);
    $stmtAddebiti->execute([
        ':id_camera' => $camera,
        ':giorno_in' => $stay['giorno_in'],
        ':giorno_out' => $stay['giorno_out'],
    ]);
    $addebiti = $stmtAddebiti->fetchAll(PDO::FETCH_ASSOC);

    $sqlBB = "SELECT id, id_prenotazione, tariffa, data
              FROM tabella_pernottamento
              WHERE id_prenotazione = :id_prenotazione
              ORDER BY id ASC";
    $stmtBB = $pdo->prepare($sqlBB);
    $stmtBB->execute([':id_prenotazione' => $stay['id_prenotazione']]);
    $pernottamenti = $stmtBB->fetchAll(PDO::FETCH_ASSOC);

    $totAd = array_reduce($addebiti, static function ($total, $item) {
        return $total + ((float) $item['prezzo'] * (int) $item['quantita']);
    }, 0.0);

    $totBB = array_reduce($pernottamenti, static function ($total, $item) {
        return $total + (float) $item['tariffa'];
    }, 0.0);

    echo json_encode([
        'stay' => $stay,
        'addebiti' => $addebiti,
        'pernottamenti' => $pernottamenti,
        'totAd' => $totAd,
        'totBB' => $totBB,
    ]);
} catch (Throwable $e) {
    error_log('Errore dettaglio camera: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
