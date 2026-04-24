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

    if (!$camera) {
        header('Content-Type: application/json');
        echo json_encode([['totAd' => 0]]);
        exit;
    }

    try {
        $stay = getCurrentStayByCamera($pdo, $camera);

        if (!$stay) {
            header('Content-Type: application/json');
            echo json_encode([['totAd' => 0]]);
            exit;
        }

        $sql = "SELECT COALESCE(SUM(da.prezzo * ta.quantita), 0) as totAd
                FROM tabella_addebiti ta
                JOIN descrizione_addebito da ON ta.id_addebito = da.id_addebito
                WHERE ta.id_camera = :id_camera
                  AND ta.data >= :giorno_in
                  AND ta.data <= :giorno_out";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_camera' => $camera,
            ':giorno_in' => $stay['giorno_in'],
            ':giorno_out' => $stay['giorno_out'],
        ]);

        header('Content-Type: application/json');
        echo json_encode($stmt->fetchAll());
    } catch (Exception $e) {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([['totAd' => 0]]);
    }
}
