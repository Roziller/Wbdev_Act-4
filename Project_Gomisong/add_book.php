<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>
    <h2>Add a New Book</h2>
    <form method="post" action="">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Author:</label><br>
        <input type="text" name="author" required><br><br>

        <label>Year:</label><br>
        <input type="number" name="year" required><br><br>

        <button type="submit" name="submit">Add Book</button>
    </form>

    <br>
    <a href="view_books.php">View Books</a>

<?php
if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $year = (int) $_POST['year'];

    $sql = "INSERT INTO books (title, author, year) VALUES ('$title', '$author', '$year')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>Book added successfully!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
