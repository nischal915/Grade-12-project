<?php
include "../config.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $sql = "SELECT * FROM books 
            WHERE title LIKE '%$search%' 
            OR author LIKE '%$search%'";

    $result = $conn->query($sql);

    $books = [];

    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }

    echo json_encode($books);
}
?>