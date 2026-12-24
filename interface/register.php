<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config.php';

$error = '';
$selectedSection = $_POST['section'] ?? 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $companyName = trim($_POST['company_name'] ?? '');

    if (!in_array($selectedSection, ['seller', 'customer'], true)) {
        $error = 'Please select a valid account type.';
    }
    elseif ($email === '' || $username === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    }
    elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    }
    elseif (isEmailTaken($pdo, $email)) {
        $error = 'This email is already registered.';
    }
    elseif (isUsernameTaken($pdo, $username)) {
        $error = 'This username is already taken.';
    }
    elseif ($selectedSection === 'seller' && $companyName === '') {
        $error = 'Seller company name is required.';
    }
    else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {

            if ($selectedSection === 'seller') {

                $stmt = $pdo->prepare("
                    INSERT INTO users (email, username, password, role, company_name)
                    VALUES (?, ?, ?, 'seller', ?)
                ");

                $stmt->execute([
                    $email,
                    $username,
                    $hash,
                    $companyName
                ]);

            } else {

                $stmt = $pdo->prepare("
                    INSERT INTO users (email, username, password, role)
                    VALUES (?, ?, ?, 'customer')
                ");

                $stmt->execute([
                    $email,
                    $username,
                    $hash
                ]);
            }

            $userId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if ($user) {
                loginUserFromRow($user, $user['role']);
                header('Location: ../index.php');
                exit;
            }

        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= htmlspecialchars(BMW_SHOP_SITE_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-login">

<div class="container login-page">
    <div class="login-card">

        <h1>Create a new account</h1>
        <p class="login-subtitle">Register as a customer or seller.</p>

        <?php if ($error !== ''): ?>
            <div class="login-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">

            <div class="login-tabs">

                <input type="radio" id="customer" name="section" value="customer"
                    <?= $selectedSection === 'customer' ? 'checked' : '' ?>>

                <label for="customer" class="login-tab">Customer</label>

                <input type="radio" id="seller" name="section" value="seller"
                    <?= $selectedSection === 'seller' ? 'checked' : '' ?>>

                <label for="seller" class="login-tab">Seller</label>

            </div>

            <div class="seller-field" id="sellerField"
                style="<?= $selectedSection === 'seller' ? '' : 'display:none;' ?>">

                <label>
                    Company Name (unique identifier)
                    <input type="text" name="company_name"
                        value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>">
                </label>

            </div>

            <label>
                Email
                <input type="email" name="email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </label>

            <label>
                Username
                <input type="text" name="username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </label>

            <label>
                Password
                <input type="password" name="password" required>
            </label>

            <label>
                Confirm Password
                <input type="password" name="confirm" required>
            </label>

            <button class="button button--primary" type="submit">
                Register
            </button>

        </form>

        <div class="login-help">
            <p>Already have an account? <a href="../login.php">Sign in</a></p>
        </div>

    </div>
</div>

<script>
const customer = document.getElementById('customer');
const seller = document.getElementById('seller');
const sellerField = document.getElementById('sellerField');

function toggleSellerField() {
    sellerField.style.display = seller.checked ? 'block' : 'none';
}

customer.addEventListener('change', toggleSellerField);
seller.addEventListener('change', toggleSellerField);

toggleSellerField();
</script>

</body>
</html>