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
	$camera = isset($_POST['id_camera']) ? (int)$_POST['id_camera'] : null;
	
	if(!$camera){
		header('Content-Type: application/json');
		echo json_encode([['totBB' => 0]]);
		exit;
	}
	
	try {
		$sql = "SELECT id_prenotazione, tariffa FROM in_home WHERE id_camera = :id_camera";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([':id_camera' => $camera]);
		$datiAdd = $stmt->fetchAll();
		
		if(empty($datiAdd)){
			header('Content-Type: application/json');
			echo json_encode([['totBB' => 0]]);
			exit;
		}
		
		$idPreno = $datiAdd[0]['id_prenotazione'];
		
		$sql3 = "SELECT COALESCE(SUM(tariffa), 0) as totBB FROM tabella_pernottamento WHERE id_prenotazione = :id_prenotazione";
		$stmt3 = $pdo->prepare($sql3);
		$stmt3->execute([':id_prenotazione' => $idPreno]);
		$datiPernottamento = $stmt3->fetchAll();
		
		header('Content-Type: application/json');
		echo json_encode($datiPernottamento);
	} catch(Exception $e) {
		header('Content-Type: application/json');
		http_response_code(500);
		echo json_encode([['totBB' => 0]]);
	}
}	
?>
