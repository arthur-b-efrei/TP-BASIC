<?php
require __DIR__.'/utils.php';
start_session();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = get_generic_error('csrf');
    } else {
        global $USERS;
        $user = $_POST['username'] ?? '';
        $pass = $_POST['password'] ?? '';

        if (isset($USERS[$user]) && password_verify($pass, $USERS[$user])) {
            // Régénérer l'ID de session pour éviter la fixation
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
            exit;
        } else {
            $error = get_generic_error('auth');
        }
    }
}
?>
<!doctype html>
<html>
<head><title>Login – Basic</title></head>
<body>
<h2>Login (basic)</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>"; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
    Username: <input name="username"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Log in</button>
</form>
</body>
</html>