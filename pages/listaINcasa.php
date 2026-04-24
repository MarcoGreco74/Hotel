<?php 
/*ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);*/
include_once './config/connessione.php';
include_once './includes/functions.php';
?>

<div id='contenitore' class='container-container-fluid'>
<div class="row ">
<?php include './includes/sidebarL.php'; ?>
<div id="areaCentrale" class="col-6 container-fluid">
<?php
$sql3 = "SELECT * FROM in_home";
?>
<table class="table table-success table-striped table-hover">
	<thead>
		<tr><th>Prenotazione</th><th>Cognome</th><th>Nome</th><th>Camera</th><th>Pax</th><th>Day In</th><th>Day Out</th><th>Tariffa</th></tr>
	</thead>
	<tbody>
<?php
	foreach($pdo->query($sql3) as $row){ 
		$id_preno = $row['id_prenotazione']; 
		$cognome = $row['cognome'];
		$nome = $row['nome'];
		$adulti = $row['pax'];
		$camera = $row['id_camera'];
		$dayIn = $row['giorno_in'];
		$dayOut = $row['giorno_out'];
		$tariffa = $row['tariffa'];
?>	
	<tr><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= $id_preno ?></a><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= $cognome ?></a></td><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= $nome ?></a></td><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= $camera ?></a></td><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= $adulti ?></a></td><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= convertDate($dayIn) ?></a></td><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= convertDate($dayOut) ?></a></td><td><a class="page-link display-cam-link" href="#" data-camera="<?=$camera ?>"><?= $tariffa ?></a></td></tr>
<?php } ?>
</tbody>
</table>
</div>
<?php include './includes/sidebarR.php'; ?>
</div>
</div>
