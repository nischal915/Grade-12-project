<?php
include "config.php";
$book_id=$_GET['id'];
$student_id=1; // default student
$due=date("Y-m-d",strtotime("+7 days"));
$conn->query("INSERT INTO transactions(student_id,book_id,issue_date,due_date) VALUES($student_id,$book_id,CURDATE(),'$due')");
$conn->query("UPDATE books SET available_copies=available_copies-1 WHERE id=$book_id");
header("Location:index.php");
?>