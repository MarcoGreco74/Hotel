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
		echo json_encode([]);
		exit;
	}
	
	try {
		$sql = "SELECT * FROM in_home WHERE id_camera = :id_camera";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([':id_camera' => $camera]);
		$datiAdd = $stmt->fetchAll();	
		header('Content-Type: application/json');
		echo json_encode($datiAdd);
	} catch(Exception $e) {
		header('Content-Type: application/json');
		http_response_code(500);
		echo json_encode(['error' => 'Database error']);
	}
}	
?>
