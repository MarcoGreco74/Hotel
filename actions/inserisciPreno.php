<?php
if (!defined('ACCESS_ALLOWED')) {
    define('ACCESS_ALLOWED', true);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/connessione.php';
require_once __DIR__ . '/../includes/functions.php';

$requiredSessionKeys = [
    'camera',
    'cognome',
    'nome',
    'periodoIn',
    'periodoOut',
    'adulti',
    'tariffa',
];

foreach ($requiredSessionKeys as $key) {
    if (!isset($_SESSION[$key])) {
        $_SESSION['areaPreno_message'] = 'Dati prenotazione mancanti. Ripeti l\'inserimento.';
        header('Location: ' . SITE_URL . 'index.php?page=areaPreno');
        exit;
    }
}

$camera = (int) $_SESSION['camera'];
$cognome = (string) $_SESSION['cognome'];
$nome = (string) $_SESSION['nome'];
$periodoIn = (string) $_SESSION['periodoIn'];
$periodoOut = (string) $_SESSION['periodoOut'];
$pax = (int) $_SESSION['adulti'];
$tariffa = (int) $_SESSION['tariffa'];

try {
    if (cameraHasDateConflict($pdo, $camera, $periodoIn, $periodoOut)) {
        $_SESSION['areaPreno_message'] = 'Camera occupata nel periodo richiesto.';
        $_SESSION['areaPreno_user'] = [
            'prenotazione' => '',
            'camera' => $camera,
            'cognome' => $cognome,
            'nome' => $nome,
            'periodoIn' => $periodoIn,
            'periodoOut' => $periodoOut,
            'adulti' => $pax,
            'tariffa' => $tariffa,
        ];
        header('Location: ' . SITE_URL . 'index.php?page=areaPreno');
        exit;
    }

    $sqlPreno = "INSERT INTO preno
        (id_prenotazione, cognome, nome, id_camera, giorno_in, giorno_out, tariffa, pax, checked)
        VALUES (NULL, :cognome, :nome, :id_camera, :giorno_in, :giorno_out, :tariffa, :pax, :checked)";
    pdoQuery($pdo, $sqlPreno, [
        ':cognome' => $cognome,
        ':nome' => $nome,
        ':id_camera' => $camera,
        ':giorno_in' => $periodoIn,
        ':giorno_out' => $periodoOut,
        ':tariffa' => $tariffa,
        ':pax' => $pax,
        ':checked' => 0,
    ]);

    $sqlCamera = "UPDATE camere SET disponibilita = :disponibilita WHERE id_camera = :id_camera";
    pdoQuery($pdo, $sqlCamera, [
        ':disponibilita' => 1,
        ':id_camera' => $camera,
    ]);

    $sqlOccupata = "INSERT INTO camere_occupate (id_camOccupata, day_in, day_out)
                    VALUES (:id_camOccupata, :day_in, :day_out)";
    pdoQuery($pdo, $sqlOccupata, [
        ':id_camOccupata' => $camera,
        ':day_in' => $periodoIn,
        ':day_out' => $periodoOut,
    ]);

    unset(
        $_SESSION['prenotazione'],
        $_SESSION['camera'],
        $_SESSION['cognome'],
        $_SESSION['nome'],
        $_SESSION['periodoIn'],
        $_SESSION['periodoOut'],
        $_SESSION['adulti'],
        $_SESSION['tariffa']
    );

    $_SESSION['listaPreno_message'] = 'Prenotazione inserita correttamente.';
    header('Location: ' . SITE_URL . 'index.php?page=listaPreno');
    exit;
} catch (Throwable $e) {
    $_SESSION['areaPreno_message'] = 'Errore durante il salvataggio della prenotazione.';
    header('Location: ' . SITE_URL . 'index.php?page=areaPreno');
    exit;
}
