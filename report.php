<?php
include 'db_connect.php';

$res = $conn->query("SELECT ib.id, b.title, b.author, ib.issued_to, ib.issue_date, ib.return_date 
                     FROM issued_books ib 
                     JOIN books b ON ib.book_id=b.id");

echo "<table>
<tr><th>ID</th><th>Title</th><th>Author</th><th>Issued To</th><th>Issue Date</th><th>Return Date</th></tr>";

while($r = $res->fetch_assoc()){
    $returnDate = $r['return_date'] ? $r['return_date'] : '-';
    echo "<tr>
            <td>{$r['id']}</td>
            <td>{$r['title']}</td>
            <td>{$r['author']}</td>
            <td>{$r['issued_to']}</td>
            <td>{$r['issue_date']}</td>
            <td>$returnDate</td>
          </tr>";
}
echo "</table>";
?>
