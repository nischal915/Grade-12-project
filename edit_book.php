<?php
include "config.php";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $stmt=$conn->prepare("UPDATE books SET title=?,author=?,category=?,total_copies=?,available_copies=? WHERE id=?");
    $stmt->bind_param("sssiii",$_POST['title'],$_POST['author'],$_POST['category'],$_POST['total'],$_POST['available'],$_POST['id']);
    $stmt->execute();
    header("Location:index.php");exit;
}

$id=$_GET['id'];
$res=$conn->query("SELECT * FROM books WHERE id=$id");
$book=$res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Book</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>Edit Book</header>
<div class="container">
<div class="card">
<form method="POST">
<input type="hidden" name="id" value="<?= $book['id'] ?>">
<input type="text" name="title" value="<?= $book['title'] ?>" required>
<input type="text" name="author" value="<?= $book['author'] ?>" required>
<input type="text" name="category" value="<?= $book['category'] ?>">
<input type="number" name="total" value="<?= $book['total_copies'] ?>" required>
<input type="number" name="available" value="<?= $book['available_copies'] ?>" required>
<button type="submit">Update Book</button>
</form>
</div>
</div>
</body>
</html>