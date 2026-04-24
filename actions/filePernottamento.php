<?php
define('ACCESS_ALLOWED', true);
session_start();
header('Content-Type: application/json');

include_once '../config/connessione.php';
include_once '../config/config.php';
include_once '../includes/functions.php';

requireLogin();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$camera = isset($_POST['id_camera']) ? (int)$_POST['id_camera'] : null;
	
	if(!$camera){
		http_response_code(400);
		echo json_encode(['error' => 'Camera non specificata']);
		exit;
	}
	
	try {
		$stay = getCurrentStayByCamera($pdo, $camera);
		
		if(!$stay){
			http_response_code(404);
			echo json_encode(['error' => 'Camera non occupata']);
			exit;
		}
		
		$inserted = chargeDailyBbForStay($pdo, $stay);
		$idPreno = (int) $stay['id_prenotazione'];

		$sql3 = "SELECT * FROM tabella_pernottamento WHERE id_prenotazione = :id_prenotazione ORDER BY id DESC";
		$stmt3 = $pdo->prepare($sql3);
		$stmt3->execute([':id_prenotazione' => $idPreno]);
		$datiPernottamento = $stmt3->fetchAll();
		
		echo json_encode([
			'success' => true,
			'inserted' => $inserted,
			'rows' => $datiPernottamento,
		]);
	} catch(InvalidArgumentException $e) {
		http_response_code(422);
		echo json_encode(['success' => false, 'error' => $e->getMessage()]);
	} catch(Throwable $e) {
		error_log('Errore addebito BB: ' . $e->getMessage());
		http_response_code(500);
		echo json_encode(['success' => false, 'error' => 'Database error']);
	}
}
?>

