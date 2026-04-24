<?php
session_start();
define('ACCESS_ALLOWED', true);
if (!isset($_SESSION['user'])) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'Sessione scaduta']);
    exit;
}
include_once '../config/connessione.php';

$sql = "SELECT * FROM descrizione_addebito;";
$prodotti = [];
foreach($pdo->query($sql) as $row){
    $prodotti[] = [
        'id_addebito' => $row['id_addebito'],
        'prodotto' => $row['prodotto'],
        'prezzo' => $row['prezzo']
    ];
}

header('Content-Type: application/json');
echo json_encode($prodotti);
?>