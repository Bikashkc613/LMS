<?php
include 'db_connect.php';

$id = $_GET['id'];

$conn->query("DELETE FROM books WHERE id=$id");

$conn->close();
?>
