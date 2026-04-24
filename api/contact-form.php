<?php

session_start();

header('Content-Type: application/json');

// CSRF check
if (
    !isset($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    echo json_encode(['success' => false, 'error' => 'CSRF non valido']);
    exit;
}

// Dati
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validazione
if (!$name || !$email || !$message) {
    echo json_encode(['success' => false, 'error' => 'Campi obbligatori']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Email non valida']);
    exit;
}

// Invio email (base)
$to = "tua@email.com";
$subject = "Nuovo messaggio dal sito";
$body = "Nome: $name\nEmail: $email\n\nMessaggio:\n$message";

$headers = "From: $email";

mail($to, $subject, $body, $headers);

// Risposta
echo json_encode(['success' => true]);