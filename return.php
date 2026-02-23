<?php
include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

$transaction_id = $data['transaction_id'];

$result = $conn->query("SELECT * FROM transactions WHERE id = $transaction_id");
$row = $result->fetch_assoc();

$due = new DateTime($row['due_date']);
$today = new DateTime();

$late_fee = 0;

if ($today > $due) {
    $days = $due->diff($today)->days;
    $late_fee = $days * 2; // $2 per day
}

$conn->query("UPDATE transactions 
SET return_date = CURDATE(), late_fee = $late_fee 
WHERE id = $transaction_id");

$conn->query("UPDATE books 
SET available_copies = available_copies + 1 
WHERE id = {$row['book_id']}");

echo json_encode(["late_fee" => $late_fee]);
?>