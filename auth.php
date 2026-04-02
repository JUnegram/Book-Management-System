<?php
require_once 'session_helper.php';

redirect_if_logged_in();

$action = $_GET['action'] ?? '';
$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Authentication</title>
</head>
<body>
<h1>Welcome</h1>

<?php if ($message): ?>
    <p style="color:red;"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<button onclick="window.location.href='login.php'">Login</button>
<button onclick="window.location.href='registration.php'">Register</button>

</body>
</html>
