<?php
include_once __DIR__ . '/../config/connessione.php';
include_once __DIR__ . '/../includes/functions.php';

// camere occupate
$sql = "SELECT id_camera FROM in_home";
$datiInHome = pdoQuery($pdo, $sql)->fetchAll(PDO::FETCH_COLUMN);

// tutte le camere
$sql2 = "SELECT id_camera FROM camere ORDER BY id_camera ASC";
$camere = pdoQuery($pdo, $sql2)->fetchAll(PDO::FETCH_COLUMN);
?>

<?php
$roomCategories = [
  'Singole X' => [0,1,2,15,16,17,30,31,32,45,46,47],
  'Doppie XX' => [3,4,5,18,19,20,33,34,35,48,49,50],
  'Doppie M' => [6,7,8,21,22,23,36,37,38,51,52,53],
  'Triple XXX' => [9,10,11,24,25,26,39,40,41,54,55,56],
  'Triple MX' => [12,13,14,27,28,29,42,43,44,57,58,59],
];

$btnColors = ['btn-success', 'btn-info', 'btn-primary'];

foreach ($roomCategories as $label => $indexes): ?>
  <div class="col bg-dark d-flex align-items-start flex-column mb-3 sidebarR">
    <nav class="nav flex-column text-center">
      <div class="p-2 text-white fw-bold">
        Camere<br><?= htmlspecialchars($label) ?>
      </div>

      <?php foreach ($indexes as $j => $idx):
        $roomId = $camere[$idx] ?? null;
        if (!$roomId) continue;

        $isOccupied = in_array($roomId, $datiInHome, true);

        $btnClass = 'btn ' . $btnColors[$j % count($btnColors)];
        if ($isOccupied) {
          $btnClass .= ' btn-danger';
        }
      ?>
        <div class="p-2">
          <a
            href="#"
            class="room display-cam-link"
            data-camera="<?= (int)$roomId ?>"
            aria-label="Apri dettagli camera <?= (int)$roomId ?>"
          >
            <button type="button" class="<?= $btnClass ?>">
              <?= (int)$roomId ?>
            </button>
          </a>
        </div>
      <?php endforeach; ?>
    </nav>
  </div>
<?php endforeach; ?>

<!--MODAL BOX ck-out -->
<div class="modal fade" id="mb" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content" style='border:5px solid green; height:750px; overflow: auto;'>
      <div class="modal-header" style='background-color:#d5e2ef;'>
		<div class="row">
		<div class="col">
		<label><h5 class="modal-title" id="exampleModalLabel">Cognome </h5></label>
		<input type="text" class="form-control" id ="cognomeMB" placeholder="First name" aria-label="First name">
		</div>
		<div class="col">
		<label><h5 class="modal-title" id="exampleModalLabel">Nome </h5></label>
		<input type="text" class="form-control" id="nomeMB" placeholder="Last name" aria-label="Last name">
		</div>
		<div class="col">
		<label><h5 class="modal-title" id="exampleModalLabel">Camera</h5></label>
		<input type="text" class="form-control" id="cameraMB" placeholder="Camera" aria-label="Camera">
		</div>
		<div class="col">
		<label><h5 class="modal-title" id="exampleModalLabel">Tariffa</h5></label>
		<input type="text" class="form-control" id="tariffaMB" placeholder="Tariffa" aria-label="Tariffa" readonly>
		</div>
		</div>
      </div>
      <div class="modal-body">	
			<table class="table table-striped" id="tableMB">
				<thead>
					<tr><th>Data</th><th>Reparto</th><th>Descrizione</th><th>Quantità</th><th>Prezzo Unità</th><th>Prezzo totale</th></tr>
				</thead>
				<tbody>				
				</tbody>
			</table>
			<div id='totaleMB'></div>
      </div>
      <div class="modal-footer" style='background-color:#d5e2ef;'>
	  <form action="<?= SITE_URL ?>actions/gestioneCKout.php" method="POST">
	    <input type="hidden" name="camCKout" id="camCKout">
        <input type="radio" id="tipoDocRicevuta" name="tipoDoc" value="Ricevuta">
        <label for="tipoDocRicevuta">Ricevuta fiscale</label><br>
        <input type="radio" id="tipoDocFattura" name="tipoDoc" value="Fattura">
        <label for="tipoDocFattura">Fattura</label><br> 
		<input type="submit" class="btn btn-success" value="Emetti documento fiscale">
	  </form>
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Chiudi</button>
      </div>
    </div>
  </div>
</div>
<!-- fine modal -->

<!--MODAL BOX modificaSoggiorno -->
<div class="modal fade" id="mbModifica" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content" style='border:5px solid green; height:250px; overflow: auto;'>
      <div class="modal-header" style='background-color:#d5e2ef;'>
		<div class="row">
		<div class="col">
		<form id="formModificaSoggiorno">
			<input type="hidden" id="id_camera_mod" name="id_camera">

			<div class="mb-2">
				<label><h5 class="modal-title" id="exampleModalLabel">Cognome</h5></label>
				<input type="text" id="cognomeModifica" name="cognome" class="form-control">
			</div>

			<div class="mb-2">
				<label><h5 class="modal-title" id="exampleModalLabel">Nome</h5></label>
				<input type="text" id="nomeModifica" name="nome" class="form-control">
			</div>

			<div class="mb-2">
				<label>Data In</label>
				<input type="date" id="inModifica" name="giorno_in" class="form-control">
			</div>

			<div class="mb-2">
				<label>Data Out</label>
				<input type="date" id="outModifica" name="giorno_out" class="form-control">
			</div>

			<div class="mb-2">
				<label>Pax</label>
				<input type="number" id="paxModifica" name="pax" class="form-control">
			</div>

			<div class="col">
				<label><h5 class="modal-title" id="exampleModalLabel">Tariffa</h5></label>
				<input type="number" class="form-control" id="tariffaModifica" name ="tariffa" placeholder="Tariffa" aria-label="Tariffa">
			</div>
			
			<button type="submit" class="btn btn-primary">Salva modifiche</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- fine modal -->

<!-- modal gestione trasferimento addebito -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Trasferisci addebito</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
	  <div style="border: 2px solid blue; width:80px;" id="currentRoom"></div>
        <select name="camTrasf" id="camTrasf">
			<option>Seleziona camera</option>
		<?php
	      foreach($datiInHome as $occupiedRoom){ ?>	
	        <option value='<?= (int) $occupiedRoom ?>'><?= (int) $occupiedRoom ?></option>
		  <?php } ?>	
         </select>
		 <div id='msgTrasf'></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="btnConfermaTrasfAdd">Trasferisci</button>
      </div>
    </div>
  </div>
</div>
<!-- fine modal -->



