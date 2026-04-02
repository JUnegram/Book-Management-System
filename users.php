<?php
require_once 'db_connect.php';
require_once 'session_helper.php';

require_login();
$me = current_user();
if (!$me || $me['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'])) {
    $user_id = (int)$_POST['user_id'];
    $role = $_POST['role'] === 'admin' ? 'admin' : 'staff';

    $stmt = get_db()->prepare('UPDATE users SET role = ? WHERE id = ?');
    $stmt->execute([$role, $user_id]);

    if ($user_id === $me['id']) {
        $stmt = get_db()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$user_id]);
        $updated_user = $stmt->fetch();
        login_user($updated_user);
        header('Location: index.php');
        exit;
    }

    header('Location: users.php');
    exit;
}

$users = get_db()->query('SELECT id, username, full_name, role, created_at FROM users ORDER BY id ASC')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
</head>
<body>
<h2>User Management</h2>
<p>
    <a href="index.php">Back to Books</a>
    <?php if (isset($me)): ?>
    <?php endif; ?>
</p>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Full Name</th>
        <th>Role</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?php echo htmlspecialchars($u['id']); ?></td>
            <td><?php echo htmlspecialchars($u['username']); ?></td>
            <td><?php echo htmlspecialchars($u['full_name']); ?></td>
            <td><?php echo htmlspecialchars($u['role']); ?></td>
            <td><?php echo htmlspecialchars($u['created_at']); ?></td>
            <td>
                <form method="post" action="users.php" style="margin:0">
                    <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
                    <select name="role">
                        <option value="staff" <?php echo $u['role'] === 'staff' ? 'selected' : ''; ?>>Staff</option>
                        <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <button type="submit">Change</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
