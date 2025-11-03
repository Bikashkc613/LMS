<?php
include 'db_connect.php';

$action = $_GET['action'] ?? '';

if($action == 'view'){
    $res = $conn->query("SELECT * FROM books");
    echo "<table>
            <tr><th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Year</th><th>Status</th><th>Actions</th></tr>";
    while($row = $res->fetch_assoc()){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['author']}</td>
                <td>{$row['genre']}</td>
                <td>{$row['year']}</td>
                <td>{$row['status']}</td>
                <td>
                  <button onclick='editBook({$row['id']})'>Edit</button>
                  <button onclick='deleteBook({$row['id']})'>Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
}

elseif($action == 'save'){
    $id = $_POST['id'] ?? 0;
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];

    if($id){
        $conn->query("UPDATE books SET title='$title', author='$author', genre='$genre', year='$year' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO books(title,author,genre,year) VALUES('$title','$author','$genre',$year)");
    }
}

elseif($action == 'delete'){
    $id = $_GET['id'];
    $conn->query("DELETE FROM books WHERE id=$id");
}

elseif($action == 'get'){
    $id = $_GET['id'];
    $res = $conn->query("SELECT * FROM books WHERE id=$id");
    echo json_encode($res->fetch_assoc());
}

elseif($action == 'search'){
    $query = $_GET['query'];
    $res = $conn->query("SELECT * FROM books WHERE title LIKE '%$query%' OR author LIKE '%$query%'");
    echo "<table>
            <tr><th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Year</th><th>Status</th><th>Actions</th></tr>";
    while($row = $res->fetch_assoc()){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['author']}</td>
                <td>{$row['genre']}</td>
                <td>{$row['year']}</td>
                <td>{$row['status']}</td>
                <td>
                  <button onclick='editBook({$row['id']})'>Edit</button>
                  <button onclick='deleteBook({$row['id']})'>Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
}
?>
