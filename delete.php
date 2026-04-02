<?php
require_once 'session_helper.php';
$require_login_replace = true;
require_login();
$me = current_user();
if (!$me || $me['role'] !== 'admin') {
    echo 'Unauthorized: admin only';
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "book_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM books WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
