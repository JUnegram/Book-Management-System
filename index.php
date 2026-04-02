<?php
require_once 'session_helper.php';
require_login();
$me = current_user();

$servername = "localhost";
$username = "root";
$password = "";
$database = "book_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM books ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Organizer</title>
</head>
<body>

<h2>Book Organizer</h2>

<button onclick="window.location.href='create.php'">
    Add New Book
</button>

<?php if (isset($me) && $me['role'] === 'admin'): ?>
    <button onclick="window.location.href='users.php'">Manage Users</button>
<?php endif; ?>
<?php if (isset($me)): ?>
    <button onclick="window.location.href='logout.php'">Logout (<?php echo htmlspecialchars($me['username']); ?>)</button>
<?php endif; ?>


<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Book ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Publication Year</th>
        <th>Publisher</th>
        <th>ISBN</th>
    </tr>

<?php
if ($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['title']."</td>
                <td>".$row['author']."</td>
                <td>".$row['genre']."</td>
                <td>".$row['publication_year']."</td>
                <td>".$row['publisher']."</td>
                <td>".$row['isbn']."</td>
              </tr>";
    }

} else {
    echo "<tr><td colspan='7'>No books found</td></tr>";
}
?>

</table>

<br><br>
<hr>

<h3>Edit Book</h3>
<form action="edit.php" method="GET">
    Enter Book ID:
    <input type="number" name="id" required>
    <button type="submit">Edit</button>
</form>

<br>

<?php if (isset($me) && $me['role'] === 'admin'): ?>
    <h3>Delete Book</h3>
    <form action="delete.php" method="GET">
        Enter Book ID:
        <input type="number" name="id" required>
        <button type="submit">Delete</button>
    </form>
<?php endif; ?>

</body>
</html>
