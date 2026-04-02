<?php
require_once 'db_connect.php';
require_once 'session_helper.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $role      = 'staff';

    if ($username && $password && $full_name) {
        $stmt = get_db()->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username already taken';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = get_db()->prepare(
                'INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$username, $hash, $full_name, $role]);
            $success = 'Registration successful!';
        }
    } else {
        $error = 'All fields are required';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
<h1>Register</h1>

<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
    <a href="login.php"><button type="button">Go to Login</button></a>
<?php else: ?>

<form method="post" action="registration.php">
    <label>Username:<br>
        <input type="text" name="username" required>
    </label><br><br>
    <label>Password:<br>
        <input type="password" name="password" required>
    </label><br><br>
    <label>Full Name:<br>
        <input type="text" name="full_name" required>
    </label><br><br>
    <button type="submit">Register</button>
</form>

<?php endif; ?>

<p><a href="auth.php">Back to Home</a></p>

</body>
</html>

