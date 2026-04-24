<?php
if (!defined('ACCESS_ALLOWED')) {
    die('Accesso diretto non consentito');
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="container-fluid" >
<!-- TOP BAR -->
<div class='container-container-fluid'>
<div class="row topbar" >

    <div class="col-9 d-flex align-items-center">

    <!-- USER  -->
    <div class="user-box me-3">
        👤 <?= htmlspecialchars($_SESSION['user'] ?? '') ?>
    </div>

    <!-- MENU CENTRALE -->
    <ul class="nav nav-tabs flex-grow-1 justify-content-center">

        <li class="nav-item">
            <a href="<?= SITE_URL ?>index.php?page=listaPreno" class="nav-link text-white">Lista prenotazioni</a>
        </li>
        <li class="nav-item">
            <a href="<?= SITE_URL ?>index.php?page=listaINcasa" class="nav-link text-white">In casa</a>
        </li>
        <li class="nav-item">
            <a href="<?= SITE_URL ?>index.php?page=listaPartenze" class="nav-link text-white">Partenze di oggi</a>
        </li>
        <li class="nav-item">
            <a href="<?= SITE_URL ?>index.php?page=listaArrivi" class="nav-link text-white">Arrivi di oggi</a>
        </li>

    </ul>

</div>
	
    <div class="col-3 ">
<!-- COLLAPSE--> 
	  <p><span style='color:white;'>Leggenda colori camere</span>
  <button class="btn btn-success" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample1" aria-expanded="false" aria-controls="collapseExample1">
  </button>
  <button class="btn btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample2" aria-expanded="false" aria-controls="collapseExample2">  
  </button>
  <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample3" aria-expanded="false" aria-controls="collapseExample3">  
  </button>
  <button class="btn btn-danger" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample4" aria-expanded="false" aria-controls="collapseExample4">  
  </button>
</p>
<div class="collapse" id="collapseExample1">
  <div class="card card-body">
    Camere con vista giardino.
  </div>
</div>
<div class="collapse" id="collapseExample2">
  <div class="card card-body">
    Camere con vista piscina
  </div>
</div>
<div class="collapse" id="collapseExample3">
  <div class="card card-body">
    Camere con vista mare
  </div>
</div>
<div class="collapse" id="collapseExample4">
  <div class="card card-body">
    Camere occupate
  </div>
</div>
<!-- FINE COLLAPSE --> 
    </div>
  </div>
  </div>
  </div>
 
