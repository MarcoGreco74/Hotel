<?php
define('ACCESS_ALLOWED', true);
session_start();
if (!isset($_SESSION['user'])) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'Sessione scaduta']);
    exit;
}
include_once __DIR__ . '/../config/connessione.php';

header('Content-Type: application/json'); 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo non consentito']);
    exit;
}

$camera = filter_input(INPUT_POST, 'id_camera', FILTER_VALIDATE_INT);

if (!$camera) {
    echo json_encode([]); 
    exit;
}

try {
    $sql = "SELECT * FROM in_home WHERE id_camera = :id_camera LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_camera' => $camera]);

    $dato = $stmt->fetch(PDO::FETCH_ASSOC);

   
    echo json_encode($dato ? [$dato] : []);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database error',
    ]);
}