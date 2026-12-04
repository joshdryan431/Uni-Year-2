<?php
/**
 * register.php
 * New user registration. Validates every field, makes sure the username is
 * unique, hashes the password and inserts the user into the Users table.
 */
$public = true;
$title  = 'Register';

require_once 'config.php';

// Form fields, so we can loop over them instead of repeating code
$fields = ['username', 'password', 'confirm', 'first', 'surname',
           'addr1', 'addr2', 'city', 'phone', 'mobile'];

$values = array_fill_keys($fields, '');   // sticky form values
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and trim all inputs
    foreach ($fields as $field) {
        $values[$field] = trim($_POST[$field] ?? '');
    }

    // 1. Required fields (address line 2 and telephone are optional)
    $required = [
        'username' => 'Username',        'password' => 'Password',
        'confirm'  => 'Confirm password', 'first'    => 'First name',
        'surname'  => 'Surname',         'addr1'    => 'Address line 1',
        'city'     => 'City',            'mobile'   => 'Mobile',
    ];
    foreach ($required as $field => $label) {
        if ($values[$field] === '') {
            $errors[] = $label . ' is required.';
        }
    }

    // 2. Mobile must be numeric and exactly MOBILE_LEN digits
    if ($values['mobile'] !== '' && !preg_match('/^\d{' . MOBILE_LEN . '}$/', $values['mobile'])) {
        $errors[] = 'Mobile must be numeric and exactly ' . MOBILE_LEN . ' digits.';
    }

    // 3. Password length
    if ($values['password'] !== '' && strlen($values['password']) !== PASSWORD_LEN) {
        $errors[] = 'Password must be ' . PASSWORD_LEN . ' characters.';
    }

    // 4. Password confirmation
    if ($values['password'] !== $values['confirm']) {
        $errors[] = 'Passwords do not match.';
    }

    // 5. Optional telephone must be numeric if entered
    if ($values['phone'] !== '' && !ctype_digit($values['phone'])) {
        $errors[] = 'Telephone must be numeric.';
    }

    // 6. Only touch the database if the form passed validation
    if (!$errors) {
        // Username must be unique
        $stmt = db()->prepare('SELECT 1 FROM Users WHERE Username = ?');
        $stmt->execute([$values['username']]);

        if ($stmt->fetch()) {
            $errors[] = 'That username is already taken.';
        } else {
            $insert = db()->prepare('INSERT INTO Users VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $insert->execute([
                $values['username'],
                password_hash($values['password'], PASSWORD_DEFAULT),  // never store plain text
                $values['first'],
                $values['surname'],
                $values['addr1'],
                $values['addr2'],
                $values['city'],
                $values['phone'],
                $values['mobile'],
            ]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}

include 'header.php';
?>
<div class="card">
    <h1>Create an account</h1>

    <?php foreach ($errors as $error): ?>
        <p class="alert err"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post" class="grid">
        <label>Username
            <input name="username" value="<?= e($values['username']) ?>">
        </label>
        <label>First name
            <input name="first" value="<?= e($values['first']) ?>">
        </label>
        <label>Surname
            <input name="surname" value="<?= e($values['surname']) ?>">
        </label>
        <label>Address line 1
            <input name="addr1" value="<?= e($values['addr1']) ?>">
        </label>
        <label>Address line 2
            <input name="addr2" value="<?= e($values['addr2']) ?>">
        </label>
        <label>City
            <input name="city" value="<?= e($values['city']) ?>">
        </label>
        <label>Telephone (optional)
            <input name="phone" value="<?= e($values['phone']) ?>">
        </label>
        <label>Mobile (<?= MOBILE_LEN ?> digits)
            <input name="mobile" maxlength="<?= MOBILE_LEN ?>" value="<?= e($values['mobile']) ?>">
        </label>
        <label>Password (<?= PASSWORD_LEN ?> characters)
            <input type="password" name="password">
        </label>
        <label>Confirm password
            <input type="password" name="confirm">
        </label>

        <button class="btn">Register</button>
    </form>

    <p>Already registered? <a href="login.php">Login</a></p>
</div>
<?php include 'footer.php'; ?>
