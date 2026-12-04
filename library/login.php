<?php
/**
 * login.php
 * Lets a registered user log in. Verifies the username and the hashed password,
 * then stores the username in the session.
 */
$public = true;
$title  = 'Login';

require_once 'config.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        // Validation: both fields are required
        $error = 'Please enter username and password.';
    } else {
        // Look up the stored password hash for this username
        $stmt = db()->prepare('SELECT Password FROM Users WHERE Username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();

        if ($row) {
            $stored = $row['Password'];
            // Hashed passwords start with $2y$. Older/sample rows may be plain text.
            $isHash = str_starts_with($stored, '$2y$');
            $valid  = $isHash ? password_verify($password, $stored) : hash_equals($stored, $password);

            if ($valid) {
                // Upgrade a plain-text password to a secure hash on first login
                if (!$isHash) {
                    db()->prepare('UPDATE Users SET Password = ? WHERE Username = ?')
                        ->execute([password_hash($password, PASSWORD_DEFAULT), $username]);
                }
                session_regenerate_id(true);   // prevents session fixation
                $_SESSION['user'] = $username;
                header('Location: search.php');
                exit;
            }
        }

        // Same message for unknown user / wrong password (doesn't reveal which)
        $error = 'Invalid username or password.';
    }
}

include 'header.php';
?>
<div class="card narrow">
    <h1>Login</h1>

    <?php if ($error): ?>
        <p class="alert err"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
        <p class="alert ok">Registration successful. Please log in.</p>
    <?php endif; ?>

    <form method="post">
        <label>Username
            <input name="username" value="<?= e($_POST['username'] ?? '') ?>" required>
        </label>

        <label>Password
            <input type="password" name="password" required>
        </label>

        <button class="btn">Login</button>
    </form>

    <p>New here? <a href="register.php">Register</a></p>
</div>
<?php include 'footer.php'; ?>
