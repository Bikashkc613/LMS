<?php
include 'db_connect.php';

$result = $conn->query("SELECT * FROM books");

if ($result->num_rows > 0) {
  echo "<table><tr><th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Year</th><th>Action</th></tr>";
  while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['author']}</td>
            <td>{$row['genre']}</td>
            <td>{$row['year']}</td>
            <td><button onclick='deleteBook({$row['id']})'>Delete</button></td>
          </tr>";
  }
  echo "</table>";
} else {
  echo "No books found.";
}

$conn->close();
?>
