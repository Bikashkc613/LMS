<?php
include 'db_connect.php';

$book_id = $_POST['book_id'];
$return_date = date('Y-m-d');

$conn->query("UPDATE issued_books SET returned=1, return_date='$return_date' WHERE book_id=$book_id AND returned=0");
$conn->query("UPDATE books SET status='available' WHERE id=$book_id");
?>
