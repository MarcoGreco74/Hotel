<?php
define('ACCESS_ALLOWED', true);
session_start();
/*ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);*/
require_once __DIR__ . '/../config/config.php';
include_once '../config/connessione.php';
include_once '../includes/functions.php';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>
<body>
<div id='contenitore' class='container-container-fluid'>
<div class="row ">
<?php include '../includes/sidebarL.php'; ?>
<div id="areaCentrale" class="col-6 container-fluid checkedWI">
<?php
$idPreno = intval($_SESSION['walkin']['prenotazione']);
$camera = intval($_SESSION['walkin']['camera']);
$cognome = $_SESSION['walkin']['cognome'];
$nome = $_SESSION['walkin']['nome'];
$in = strtotime($_SESSION['walkin']['periodoIn']);
$out = strtotime($_SESSION['walkin']['periodoOut']);
$periodoIn = date('Y-m-d', $in);
$periodoOut = date('Y-m-d', $out);
$pax = intval($_SESSION['walkin']['adulti']);
$tariffa = intval($_SESSION['walkin']['tariffa']);
try{
	if($periodoIn !== date('Y-m-d')){
		throw new RuntimeException('Il walk-in puo avere solo la data di oggi.');
	}

	$arguments1 = [
		'cognome'=>$cognome,
		'nome'=>$nome,
		'id_camera'=>$camera,
		'giorno_in'=>$periodoIn,
		'giorno_out'=>$periodoOut,
		'tariffa'=>$tariffa,
		'pax'=>$pax,
		'checked'=>0,
	];
	if(!cameraHasDateConflict($pdo, $camera, $periodoIn, $periodoOut)){
	$sql10 = "INSERT INTO preno (id_prenotazione, cognome, nome, id_camera, giorno_in, giorno_out, tariffa, pax, checked ) VALUES(NULL, :cognome, :nome, :id_camera, :giorno_in, :giorno_out, :tariffa, :pax, :checked);";
	$inserisciPreno = pdoQuery($pdo, $sql10, $arguments1);
	if($sql10){
	   $idPreno = (int) $pdo->lastInsertId();
	   $nonDisp = 1;
	   $arguments2 = [
		 'disponibilita'=>$nonDisp,
		 'id_camera'=>$camera,		 
	   ];
	   	$sql2 = "UPDATE camere SET disponibilita = :disponibilita WHERE id_camera = :id_camera";  
		$camOccupate = pdoQuery($pdo, $sql2, $arguments2);
		
		$arguments3 = [
			'id_camOccupata'=>$camera,
			'day_in'=>$periodoIn,
			'day_out'=>$periodoOut,
		];
		$sql3 = "INSERT INTO camere_occupate (id_camOccupata, day_in, day_out) VALUES(:id_camOccupata, :day_in, :day_out);";
		$camOcc = pdoQuery($pdo, $sql3, $arguments3);  
//////////////////////////////////////////		
		$arguments20 = [
			'id_prenotazione'=>$idPreno,
			'cognome'=>$cognome,
			'nome'=>$nome,
			'id_camera'=>$camera,
			'giorno_in'=>$periodoIn,
			'giorno_out'=>$periodoOut,
			'tariffa'=>$tariffa,
			'pax'=>$pax,			
		];
		$arguments30 = [
			'checked'=>1,
		    'id_prenotazione'=>$idPreno,	
		];
		$sql1 = "INSERT INTO in_home (id_prenotazione, cognome, nome, pax, id_camera, giorno_in, giorno_out, tariffa) VALUES(:id_prenotazione, :cognome, :nome, :pax, :id_camera, :giorno_in, :giorno_out, :tariffa);";
		$datiInseriti = pdoQuery($pdo, $sql1, $arguments20);
		$sql2 = "UPDATE preno SET checked = :checked WHERE id_prenotazione = :id_prenotazione;"; 
		$datiAggiornati = pdoQuery($pdo, $sql2, $arguments30);
		echo 'check-in effettuato';
/////////////////////////////////////////////		
	   }else{
		   echo "C'è stato un problema";
	   }
	}else{
		echo '<h3>Camera occupata nel periodo richiesto</h3>';
	}
  }catch(Exception $e){
	  //$e = 'Camera non disponibile';
		echo $e;
  }

?>
</div>
<?php include '../includes/sidebarR.php'; ?>
</div>
</div>
<?php include '../includes/footer.php'; ?>
</body>





		    
