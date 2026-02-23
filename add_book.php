<?php
include "config.php";

$stmt = $conn->prepare("INSERT INTO books (title, author, category, total_copies, available_copies) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssii", $_POST['title'], $_POST['author'], $_POST['category'], $_POST['copies'], $_POST['copies']);
$stmt->execute();

header("Location: index.php");
?>