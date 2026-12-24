<?php
require_once __DIR__ . '/interface/db.php';
require_once __DIR__ . '/interface/auth.php';
require_once __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identity === '' || $password === '') {
        $error = 'Please enter your email/username and password.';
    } else {

        // SINGLE unified users table login
        $stmt = $pdo->prepare("
            SELECT *
            FROM users
            WHERE username = ? OR email = ?
            LIMIT 1
        ");
        $stmt->execute([$identity, $identity]);
        $user = $stmt->fetch();

        if ($user && verifyPassword($password, $user['password'])) {

            // role comes from DB now
            loginUserFromRow($user, $user['role']);

            header('Location: index.php');
            exit;

        } else {
            $error = 'Login failed. Check your credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-login">

<div class="container login-page">
    <div class="login-card">

        <h1>Sign in to <?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="login-subtitle">Login with your account</p>

        <?php if ($error !== ''): ?>
            <div class="login-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">

            <label>
                Email or Username
                <input type="text" name="identity"
                    value="<?= htmlspecialchars($_POST['identity'] ?? '') ?>"
                    required>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <button class="button button--primary" type="submit">
                Login
            </button>

        </form>

        <div class="login-help">
            <p><a href="interface/register.php">Register a new account</a></p>
        </div>

    </div>
</div>

</body>
</html>