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
	$idProd = isset($_POST['id']) ? (int)$_POST['id'] : null;
	
	if(!$idProd){
		header('Content-Type: application/json');
		http_response_code(400);
		echo json_encode(['error' => 'ID non specificato']);
		exit;
	}
	
	try {
		$sql = "DELETE FROM tabella_addebiti WHERE id = :id";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([':id' => $idProd]);
		
		header('Content-Type: application/json');
		echo json_encode(['success' => true]);
	} catch(Exception $e) {
		header('Content-Type: application/json');
		http_response_code(500);
		echo json_encode(['error' => 'Database error']);
	}
}
?>
