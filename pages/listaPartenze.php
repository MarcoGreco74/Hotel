<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './config/connessione.php';
require_once './includes/functions.php';

$page_title = "Partenze di oggi";

// Data odierna
$nowDate = (new DateTime('now', new DateTimeZone('Europe/Rome')))->format('Y-m-d');

// Query sicura
$stmt = $pdo->prepare("SELECT * FROM in_home WHERE giorno_out = :oggi");
$stmt->execute(['oggi' => $nowDate]);
$partenze = $stmt->fetchAll();
$message = $_SESSION['listaPartenze_message'] ?? '';
$errorMessage = $_SESSION['listaPartenze_error'] ?? '';
unset($_SESSION['listaPartenze_message'], $_SESSION['listaPartenze_error']);
?>

<div id="contenitore" class="container-fluid">
    <div class="row">

        <?php require './includes/sidebarL.php'; ?>

        <div id="areaCentrale" class="col-6 container-fluid">
            <?php if ($message): ?>
                <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <table class="table table-success table-striped table-hover">
                <thead>
                    <tr>
                        <th>Prenotazione</th>
                        <th>Cognome</th>
                        <th>Nome</th>
                        <th>Camera</th>
                        <th>Pax</th>
                        <th>Day In</th>
                        <th>Day Out</th>
                        <th>Tariffa</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($partenze): ?>
                    <?php foreach ($partenze as $row): ?>
                        <tr>
                            <?php
                                $camera = (int)$row['id_camera'];
                                $linkAttr = 'class="page-link display-cam-link" href="#" data-camera="' . $camera . '"';
                            ?>

                            <td><a <?= $linkAttr ?>><?= htmlspecialchars($row['id_prenotazione']) ?></a></td>
                            <td><a <?= $linkAttr ?>><?= htmlspecialchars($row['cognome']) ?></a></td>
                            <td><a <?= $linkAttr ?>><?= htmlspecialchars($row['nome']) ?></a></td>
                            <td><a <?= $linkAttr ?>><?= $camera ?></a></td>
                            <td><a <?= $linkAttr ?>><?= (int)$row['pax'] ?></a></td>
                            <td><a <?= $linkAttr ?>><?= $row['giorno_in'] ? convertDate($row['giorno_in']) : '' ?></a></td>
                            <td><a <?= $linkAttr ?>><?= $row['giorno_out'] ? convertDate($row['giorno_out']) : '' ?></a></td>
                            <td><a <?= $linkAttr ?>>€ <?= number_format((float)$row['tariffa'], 2, ',', '.') ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Nessuna partenza oggi</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>

        <?php require './includes/sidebarR.php'; ?>

    </div>
</div>
