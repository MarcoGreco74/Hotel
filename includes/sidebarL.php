<?php
$currentFile = basename($_SERVER['PHP_SELF']); // es: index.php, areaCKin.php
$currentPage = $_GET['page'] ?? '';
?>

<div class="d-flex flex-column flex-shrink-0 p-2 text-white bg-dark col-2 sidebarL">
      <span class="fs-4"><img src='<?= SITE_URL ?>assets/media/Logo.png' class='HClogo'></span>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a href="<?= SITE_URL ?>index.php?page=home" class="nav-link <?= ($currentPage === 'home') ? 'active' : 'text-white' ?>" aria-current="<?= ($currentPage === 'home') ? 'page' : 'false' ?>">
          <svg class="bi me-2" width="16" height="16"><use xlink:href="#Albergo"/></svg>
          Home
        </a>
      </li>
      <li>
        <a href="#" class="nav-link text-white">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#speedometer2"/></svg>
          Booking
        </a>
      </li>
	    <li>
        <a href="<?= SITE_URL ?>index.php?page=walkIn" class="nav-link <?= ($currentPage === 'walkIn') ? 'active' : 'text-white' ?>">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#table"/></svg>
          Walk-in
        </a>
      </li>
      <li>
        <a href="#" class="nav-link text-white">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#grid"/></svg>
          Check-out
        </a>
      </li>
      <li>
        <a href="#" class="nav-link text-white">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#people-circle"/></svg>
          Gestione tariffe
        </a>
      </li>
	  <li>
        <a href="<?= SITE_URL ?>index.php?page=areaChiusura" class="nav-link <?= ($currentPage === 'areaChiusura') ? 'active' : 'text-white' ?>">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#table"/></svg>
          Gestione Chiusura
        </a>
      </li>
	  <li>
        <a href="#" class="nav-link text-white">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#people-circle"/></svg>
          Tableau
        </a>
      </li>
	  <li>
        <a href="<?= SITE_URL ?>index.php?page=areaPreno" class="nav-link <?= ($currentPage === 'areaPreno') ? 'active' : 'text-white' ?>">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#people-circle"/></svg>
          Prenotazione 
        </a>
      </li>
	  <li>
        <a href="<?= SITE_URL ?>index.php?page=arriviFuturi" class="nav-link <?= ($currentPage === 'arriviFuturi') ? 'active' : 'text-white' ?>">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#people-circle"/></svg>
          Arrivi
        </a>
      </li>
	  <li>
        <a href="logout.php" class="nav-link text-white">
          <svg class="bi me-2" width="10" height="10"><use xlink:href="#people-circle"/></svg>
          Logout
        </a>
      </li>
    </ul>
</div>
