<?php
include "config.php";
if(!isset($_SESSION['role'])) header("Location:login.php");

if(isAdmin()){
    // Admin dashboard stats
    $total_books=$conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
    $issued_books=$conn->query("SELECT COUNT(*) as total FROM transactions WHERE return_date IS NULL")->fetch_assoc()['total'];
    $available_books=$conn->query("SELECT SUM(available_copies) as total FROM books")->fetch_assoc()['total'];
    $res=$conn->query("SELECT * FROM books");
} else {
    // Student view: only available books
    $res=$conn->query("SELECT * FROM books");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Library System</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<header>📚 Library System | Welcome, <?= $_SESSION['name'] ?> | <a href="logout.php">Logout</a></header>
<div class="container">

<?php if(isAdmin()): ?>
<div class="card" style="display:flex;justify-content:space-between;">
<div>Total Books: <?=$total_books?></div>
<div>Issued Books: <?=$issued_books?></div>
<div>Available: <?=$available_books?></div>
</div>

<div class="card">
<h3>Add New Book</h3>
<form action="add_book.php" method="POST">
<input type="text" name="title" placeholder="Title" required>
<input type="text" name="author" placeholder="Author" required>
<input type="text" name="category" placeholder="Category">
<input type="number" name="copies" placeholder="Total Copies" required>
<button type="submit">Add Book</button>
</form>
</div>
<?php endif; ?>

<div class="card">
<h3>Books</h3>
<input type="text" id="search" placeholder="Search books..." onkeyup="searchBooks()">
<table>
<tr><th>Title</th><th>Author</th><th>Category</th><th>Available</th><th>Actions</th></tr>
<?php while($row=$res->fetch_assoc()): ?>
<tr>
<td><?=$row['title']?></td>
<td><?=$row['author']?></td>
<td><?=$row['category']?></td>
<td><?=$row['available_copies']?></td>
<td>
<?php if(isAdmin()): ?>
<a href="edit_book.php?id=<?=$row['id']?>">Edit</a> |
<a href="delete_book.php?id=<?=$row['id']?>" onclick="return confirmAction('Delete this book?')">Delete</a> |
<?php endif; ?>
<?php if($row['available_copies']>0): ?>
<a href="issue_book.php?id=<?=$row['id']?>" onclick="return confirmAction('Issue this book?')">Borrow</a>
<?php else: ?>Out of stock<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php if(isAdmin()): ?>
<div class="card"><a href="history.php">📖 View Issue History</a></div>
<?php else: ?>
<div class="card"><a href="history.php">📖 My Borrowed Books</a></div>
<?php endif; ?>

</div>
</body>
</html>