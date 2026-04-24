<?php
define('ACCESS_ALLOWED', true);
session_start();
header('Content-Type: application/json');

include_once '../config/connessione.php';
include_once '../config/config.php';
include_once '../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo non consentito']);
    exit;
}

try {
    if (!canRunDailyClosure()) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'La chiusura giornaliera non puo essere eseguita prima delle ' . getDailyClosureCutoffTime() . '.',
            'cutoff_time' => getDailyClosureCutoffTime(),
        ]);
        exit;
    }

    $today = date('Y-m-d');
    $occupiedStays = getOccupiedStays($pdo);

    $processedRooms = [];
    $skippedRooms = [];

    $pdo->beginTransaction();

    foreach ($occupiedStays as $stay) {
        $cameraId = (int) ($stay['id_camera'] ?? 0);
        $inserted = chargeDailyBbForStay($pdo, $stay, $today);

        if ($inserted) {
            $processedRooms[] = $cameraId;
            continue;
        }

        $skippedRooms[] = $cameraId;
    }

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'date' => $today,
        'processed_count' => count($processedRooms),
        'skipped_count' => count($skippedRooms),
        'occupied_count' => count($occupiedStays),
        'processed_rooms' => $processedRooms,
        'skipped_rooms' => $skippedRooms,
        'message' => count($processedRooms) > 0
            ? 'Chiusura giornaliera completata.'
            : 'Nessun nuovo BB da addebitare oggi.',
    ]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Errore durante la chiusura giornaliera',
    ]);
}
