<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './config/config.php';
require_once './config/connessione.php';
require_once './includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['myUser'] ?? '');
    $password = $_POST['myPassword'] ?? '';

    // Validazione base
    if (!convalidaTesto($username, 3, 50)) {
        $errors[] = "Username non valido";
    }

    if (empty($password)) {
        $errors[] = "Inserisci la password";
    }

    if (empty($errors)) {

        $sql = "SELECT * FROM utente WHERE username = ?";
        $stmt = pdoQuery($pdo, $sql, [$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            // LOGIN OK
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id_utente'];
            $_SESSION['user'] = $user['username'];  // Aggiunto per compatibilità

            header("Location: " . SITE_URL . "index.php?page=home");
            exit;

        } else {
            $errors[] = "Credenziali non valide";
        }
    }
}
?>

<?php $hide_navbar = true; ?>

<div class="container d-flex justify-content-center align-items-center areaAccess">
  
  <div class="card p-4 shadow cardLogin">

    <h3 class="text-center mb-3">Login</h3>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
          <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST">

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="myUser" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="myPassword" class="form-control" required>
      </div>

      <div class="d-grid mb-3">
        <button type="submit" name="login" class="btn btn-dark">
          LOGIN
        </button>
      </div>

    </form>

    <div class="text-center">
      <small>
        Non hai un account? 
        <a href="index.php?page=sezioneRegister">Registrati</a>
      </small>
    </div>

  </div>

</div>
