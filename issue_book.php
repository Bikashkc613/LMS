<?php
include 'db_connect.php';

$book_id = $_POST['book_id'];
$issued_to = $_POST['issued_to'];
$issue_date = date('Y-m-d');

$conn->query("INSERT INTO issued_books (book_id, issued_to, issue_date) VALUES ($book_id, '$issued_to', '$issue_date')");
$conn->query("UPDATE books SET status='issued' WHERE id=$book_id");
?>
