<?php
require_once 'session_helper.php';
require_login();

$servername = "localhost";
$username = "root";
$password = "";
$database = "book_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    die("No Book ID provided.");
}

$id = $_GET['id'];
$error = "";

$result = $conn->query("SELECT * FROM books WHERE id = $id");

if ($result->num_rows == 0) {
    die("Book not found.");
}

$book = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $publication_year = trim($_POST['publication_year']);
    $publisher = trim($_POST['publisher']);
    $isbn = trim($_POST['isbn']);

    if (!preg_match("/^[0-9]{10,13}$/", $isbn)) {
        $error = "ISBN must be 10 to 13 digits only.";
    }

    elseif (!preg_match("/^[0-9]{4}$/", $publication_year) ||
            $publication_year < 1100 ||
            $publication_year > date("Y")) {
        $error = "Publication year must be a valid 4-digit year between 1900 and current year.";
    }

    else {

        $sql = "UPDATE books SET 
                    title='$title',
                    author='$author',
                    genre='$genre',
                    publication_year='$publication_year',
                    publisher='$publisher',
                    isbn='$isbn'
                WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error updating record: " . $conn->error;
        }
    }

    $book['title'] = $title;
    $book['author'] = $author;
    $book['genre'] = $genre;
    $book['publication_year'] = $publication_year;
    $book['publisher'] = $publisher;
    $book['isbn'] = $isbn;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>

<h2>Edit Book (ID: <?php echo $book['id']; ?>)</h2>

<?php
if (!empty($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

    Title:<br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required><br><br>

    Author:<br>
    <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required><br><br>

    Genre:<br>
    <input type="text" name="genre" value="<?php echo htmlspecialchars($book['genre']); ?>"><br><br>

    Publication Year:<br>
    <input type="number" name="publication_year" value="<?php echo htmlspecialchars($book['publication_year']); ?>" required><br><br>

    Publisher:<br>
    <input type="text" name="publisher" value="<?php echo htmlspecialchars($book['publisher']); ?>"><br><br>

    ISBN:<br>
    <input type="text" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required><br><br>

    <button type="submit">Update Book</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>
