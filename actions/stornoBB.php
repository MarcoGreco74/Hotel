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
	$idBB = isset($_POST['id']) ? (int)$_POST['id'] : null;
	
	if(!$idBB){
		header('Content-Type: application/json');
		http_response_code(400);
		echo json_encode(['error' => 'ID non specificato']);
		exit;
	}
	
	try {
		$sql = "DELETE FROM tabella_pernottamento WHERE id = :id";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([':id' => $idBB]);
		
		header('Content-Type: application/json');
		echo json_encode(['success' => true]);
	} catch(Exception $e) {
		header('Content-Type: application/json');
		http_response_code(500);
		echo json_encode(['error' => 'Database error']);
	}
}
?>
