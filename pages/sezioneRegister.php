<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './config/config.php';
require_once './config/connessione.php';
require_once './includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

	$nome = trim($_POST['nome'] ?? '');
	$cognome = trim($_POST['cognome'] ?? '');

    $username = trim($_POST['myUser'] ?? '');
    $password = $_POST['myPassword'] ?? '';

    // VALIDAZIONE
    if (!convalidaTesto($username, 3, 50)) {
        $errors[] = "Username non valido (3-50 caratteri)";
    }

    if (!resistenzaPassword($password)) {
        $errors[] = "Password debole: min 8 caratteri, maiuscola, minuscola, numero e simbolo";
    }

    if (empty($errors)) {

        // Controllo utente esistente
        $sql = "SELECT id_utente FROM utente WHERE username = ?";
        $stmt = pdoQuery($pdo, $sql, [$username]);

        if ($stmt->fetch()) {
            $errors[] = "Utente già esistente";
        } else {

            // PASSWORD SICURA 
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO utente (nome, cognome, username, password, livello_accesso)
                    VALUES (?, ?, ?, ?, ?)";

            $success = pdoQuery($pdo, $sql, [
                $nome,
                $cognome,
                $username,
                $passwordHash,
                1
            ]);

            if ($success) {
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $username;

                header("Location: " . SITE_URL . "index.php?page=sezioneAccess");
                exit;
            } else {
                $errors[] = "Errore durante la registrazione";
            }
        }
    }
}
?>
<div class="container d-flex justify-content-center align-items-center areaRegister">
  <div class="card p-4 shadow registerCard">

    <h4 class="mb-3 text-center">Registrazione</h4>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
          <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST">

	  <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required>
      </div>
	  <div class="mb-3">
        <label class="form-label">Cognome</label>
        <input type="text" name="cognome" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="myUser" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="myPassword" class="form-control" required>
        <small class="text-muted">
          Min 8 caratteri, maiuscola, numero e simbolo
        </small>
      </div>

      <div class="d-grid">
        <button type="submit" name="register" class="btn btn-primary">
          Registrati
        </button>
      </div>

    </form>
  </div>
</div>