<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './config/connessione.php';
require_once './includes/functions.php';

$page_title = "Arrivi di oggi";

$nowDate = (new DateTime('now', new DateTimeZone('Europe/Rome')))->format('Y-m-d');

$stmt = $pdo->prepare("
    SELECT *
    FROM preno
    WHERE giorno_in = :oggi
      AND checked = 0
");
$stmt->execute(['oggi' => $nowDate]);

$arrivi = $stmt->fetchAll();
$message = $_SESSION['listaArrivi_message'] ?? '';
$errorMessage = $_SESSION['listaArrivi_error'] ?? '';
unset($_SESSION['listaArrivi_message'], $_SESSION['listaArrivi_error']);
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

                <?php if ($arrivi): ?>
                    <?php foreach ($arrivi as $row): ?>
                        <?php
                            $id = (int) $row['id_prenotazione'];
                            $cognome = (string) $row['cognome'];
                            $nome = (string) $row['nome'];
                            $camera = (int) $row['id_camera'];
                            $pax = (int) $row['pax'];
                            $giornoIn = (string) $row['giorno_in'];
                            $giornoOut = (string) $row['giorno_out'];
                            $tariffa = (string) $row['tariffa'];

                            $link = 'actions/modificaPreno.php?id_prenotazione=' . urlencode((string) $id)
                                . '&cognome=' . urlencode($cognome)
                                . '&nome=' . urlencode($nome)
                                . '&id_camera=' . urlencode((string) $camera)
                                . '&pax=' . urlencode((string) $pax)
                                . '&giorno_in=' . urlencode($giornoIn)
                                . '&giorno_out=' . urlencode($giornoOut)
                                . '&tariffa=' . urlencode($tariffa);
                        ?>

                        <tr>
                            <td><a class="page-link" href="<?= $link ?>"><?= htmlspecialchars($row['id_prenotazione']) ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>"><?= htmlspecialchars($row['cognome']) ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>"><?= htmlspecialchars($row['nome']) ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>"><?= (int) $row['id_camera'] ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>"><?= (int) $row['pax'] ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>"><?= htmlspecialchars(convertDate($row['giorno_in'] ?? '') ?? '') ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>"><?= htmlspecialchars(convertDate($row['giorno_out'] ?? '') ?? '') ?></a></td>
                            <td><a class="page-link" href="<?= $link ?>">€ <?= number_format((float) $row['tariffa'], 2, ',', '.') ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Nessun arrivo oggi</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>

        <?php require './includes/sidebarR.php'; ?>

    </div>
</div>
