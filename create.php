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

$error = "";

$title = $author = $genre = $publication_year = $publisher = $isbn = "";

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
            $publication_year < 1800 ||
            $publication_year > date("Y")) {
        $error = "Publication year must be between 1800 and current year.";
    }

    else {

        $sql = "INSERT INTO books 
                (title, author, genre, publication_year, publisher, isbn)
                VALUES 
                ('$title', '$author', '$genre', '$publication_year', '$publisher', '$isbn')";

        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green;'>Book inserted successfully!</p>";
        } else {
            echo "<p style='color:red;'>Database Error: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>

<h2>Add New Book</h2>

<?php
if (!empty($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

    Title:<br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required><br><br>

    Author:<br>
    <input type="text" name="author" value="<?php echo htmlspecialchars($author); ?>" required><br><br>

    Genre:<br>
    <input type="text" name="genre" value="<?php echo htmlspecialchars($genre); ?>"><br><br>

    Publication Year:<br>
    <input type="number" name="publication_year" value="<?php echo htmlspecialchars($publication_year); ?>" required><br><br>

    Publisher:<br>
    <input type="text" name="publisher" value="<?php echo htmlspecialchars($publisher); ?>"><br><br>

    ISBN:<br>
    <input type="text" name="isbn" value="<?php echo htmlspecialchars($isbn); ?>" required><br><br>

    <button type="submit">Save Book</button>

</form>

<br>
<a href="index.php">Back</a>

</body>
</html>
