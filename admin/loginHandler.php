<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ACCESS_ALLOWED', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/connessione.php'; // $pdo
require_once __DIR__ . '/functions.php';

// Solo richieste POST AJAX
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo non consentito']);
    exit;
}

header('Content-Type: application/json');

// 1. Validazione CSRF
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token di sicurezza non valido']);
    exit;
}

// 2. Rate limiting semplice (opzionale ma consigliato)
$ip = $_SERVER['REMOTE_ADDR'];
$attempt_key = "login_attempts_$ip";
$attempts = $_SESSION[$attempt_key] ?? 0;
$last_attempt = $_SESSION["{$attempt_key}_time"] ?? 0;

if ($attempts >= 5 && (time() - $last_attempt) < 300) { // 5 tentativi in 5 minuti
    echo json_encode(['success' => false, 'message' => 'Troppi tentativi. Riprova più tardi.']);
    exit;
}

// 3. Sanitizzazione input
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';
$remember = !empty($_POST['remember']);

// 4. Validazione base
$errors = [];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email non valida';
}
if (strlen($password) < 8) {
    $errors[] = 'Password troppo corta';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// 5. Query utente (ADATTARE ALLA TUA TABELLA)
try {
    $stmt = $pdo->prepare("SELECT id, email, password_hash, name, status, last_login 
                          FROM users 
                          WHERE email = :email AND status = 'active' 
                          LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 6. Verifica password (hash bcrypt/argon2)
    if ($user && password_verify($password, $user['password_hash'])) {
        
        // ✅ Login riuscito: rigenera session ID per prevenire fixation
        session_regenerate_id(true);
        
        // Salva dati in sessione
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        // Remember me: cookie crittato (opzionale)
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            // Salva token nel DB associato all'utente (tabella remember_tokens)
            // setcookie('remember_token', $token, [
            //     'expires' => time() + (86400 * 30), // 30 giorni
            //     'path' => '/',
            //     'secure' => true,
            //     'httponly' => true,
            //     'samesite' => 'Strict'
            // ]);
        }
        
        // Aggiorna last_login
        $update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
        $update->execute(['id' => $user['id']]);
        
        // Reset tentativi
        unset($_SESSION[$attempt_key], $_SESSION["{$attempt_key}_time"]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Accesso effettuato con successo',
            'redirect' => SITE_URL . 'dashboard' // Modifica con la tua pagina di destinazione
        ]);
        
    } else {
        //Login fallito: incrementa tentativi (senza rivelare se email o password sono errati)
        $_SESSION[$attempt_key] = $attempts + 1;
        $_SESSION["{$attempt_key}_time"] = time();
        
        // Log tentativo fallito per audit (opzionale)
        error_log("Login fallito per email: $email da IP: $ip");
        
        echo json_encode(['success' => false, 'message' => 'Email o password non corretti']);
    }
    
} catch (PDOException $e) {
    // Da loggare in produzione 
    error_log("Database error in login: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore del server. Riprova più tardi.']);
}
?>