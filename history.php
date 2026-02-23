<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Issue History</title>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>
</head>
<body>
<header>📖 Issue History</header>
<div class="container">
<table>
<tr><th>Student</th><th>Book</th><th>Issue</th><th>Due</th><th>Return</th><th>Fine</th><th>Status</th></tr>
<?php
$sql="SELECT t.*,s.name,b.title FROM transactions t JOIN students s ON t.student_id=s.id JOIN books b ON t.book_id=b.id";
$res=$conn->query($sql);
while($row=$res->fetch_assoc()):
?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['title'] ?></td>
<td><?= $row['issue_date'] ?></td>
<td><?= $row['due_date'] ?></td>
<td><?= $row['return_date']??'-' ?></td>
<td>$<?= $row['fine'] ?></td>
<td>
<?php if(!$row['return_date']): ?>
<a href="return_book.php?id=<?= $row['id'] ?>" onclick="return confirmAction('Return this book?')">Return</a>
<?php else: ?>Returned<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>