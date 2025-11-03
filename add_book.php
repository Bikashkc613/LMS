<?php
include 'db_connect.php';

$title = $_POST['title'];
$author = $_POST['author'];
$genre = $_POST['genre'];
$year = $_POST['year'];

$sql = "INSERT INTO books (title, author, genre, year)
        VALUES ('$title', '$author', '$genre', '$year')";

if ($conn->query($sql) === TRUE) {
  header("Location: index.html");
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
