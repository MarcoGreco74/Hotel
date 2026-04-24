<?php
define('ACCESS_ALLOWED', true);
session_start();

if (!isset($_SESSION['user'])) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'Sessione scaduta']);
    exit;
}
include_once '../config/connessione.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $selAddebito = isset($_POST['selProd']) ? trim($_POST['selProd']) : '';
  $selCamera = isset($_POST['id_camera']) ? (int)$_POST['id_camera'] : null;
  $quantita = isset($_POST['quantita']) ? (int)$_POST['quantita'] : null;
  
  if(!$selAddebito || !$selCamera || !$quantita){
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['error' => 'Parametri mancanti']);
    exit;
  }
  
  try {
    // Prima query per ottenere id_addebito
    $sql2 = "SELECT id_addebito, reparto, prezzo FROM descrizione_addebito WHERE prodotto = :prodotto";
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([':prodotto' => $selAddebito]);
    $fetchAdd = $stmt2->fetchAll();
    
    if(empty($fetchAdd)){
      header('Content-Type: application/json');
      http_response_code(404);
      echo json_encode(['error' => 'Prodotto non trovato']);
      exit;
    }
    
    $id_add = $fetchAdd[0]['id_addebito'];
    $prezzo = $fetchAdd[0]['prezzo'];
    $reparto = $fetchAdd[0]['reparto'];
    
    // Inserimento
    $sql3 = "INSERT INTO tabella_addebiti (id, id_addebito, id_camera, quantita, data) VALUES(NULL, :id_addebito, :id_camera, :quantita, CURDATE())";
    $stmt3 = $pdo->prepare($sql3);
    $stmt3->execute([
      ':id_addebito' => $id_add,
      ':id_camera' => $selCamera,
      ':quantita' => $quantita
    ]);
    
    // Query finale
    $sql4 = "SELECT * FROM tabella_addebiti AS t_a INNER JOIN descrizione_addebito AS d_a ON t_a.id_addebito = d_a.id_addebito WHERE d_a.prodotto = :prodotto AND d_a.id_addebito = :id_addebito ORDER BY t_a.id DESC LIMIT 1";
    $stmt4 = $pdo->prepare($sql4);
    $stmt4->execute([':prodotto' => $selAddebito, ':id_addebito' => $id_add]);
    $datiProd = $stmt4->fetchAll();
    
    header('Content-Type: application/json');
    echo json_encode($datiProd);
  } catch(Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
  }
}
?>
