<?php
include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$book_id = $data['book_id'];

$due_date = date('Y-m-d', strtotime('+7 days'));

$conn->query("INSERT INTO transactions 
(user_id, book_id, issue_date, due_date) 
VALUES ($user_id, $book_id, CURDATE(), '$due_date')");

$conn->query("UPDATE books 
SET available_copies = available_copies - 1,
popularity_score = popularity_score + 1
WHERE id = $book_id");

echo json_encode(["message" => "Book Issued"]);
?>