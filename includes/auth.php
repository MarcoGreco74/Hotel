<?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
function handleLogin($pdo)
{
    if (!isset($_POST['login'])) {
        return null;
    }

    $user = trim($_POST['myUser'] ?? '');
    $pass = $_POST['myPassword'] ?? '';

    if ($user === '' || $pass === '') {
        return "Compila i campi richiesti!";
    }

    $stmt = $pdo->prepare("SELECT username, password FROM utente WHERE username = ?");
    $stmt->execute([$user]);

    $dbUser = $stmt->fetch();
    if ($dbUser && password_verify($pass, $dbUser['password'])) {

        $_SESSION['user'] = $dbUser['username'];
        $_SESSION['logged_in'] = true;
        session_regenerate_id(true);

        header("Location: index.php?page=home");
        exit;
    }

    return "Credenziali non valide";
}

?>
