<?php
include "config.php";
$id=$_GET['id'];
$res=$conn->query("SELECT * FROM transactions WHERE id=$id");
$row=$res->fetch_assoc();
$due=new DateTime($row['due_date']);
$today=new DateTime();
$fine=0;
if($today>$due) $fine=$due->diff($today)->days*5;
$conn->query("UPDATE transactions SET return_date=CURDATE(),fine=$fine WHERE id=$id");
$conn->query("UPDATE books SET available_copies=available_copies+1 WHERE id={$row['book_id']}");
header("Location:history.php");
?>