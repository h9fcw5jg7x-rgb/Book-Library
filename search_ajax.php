<?php
$host = "localhost";
$dbname = "db2579122";
$username = "2579122";
$password = "Aminasalihu123";

header("Content-Type: application/json");

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = trim($_GET['q'] ?? '');
    $results = [];

    if (strlen($query) >= 1) {
        $stmt = $conn->prepare("SELECT id, title, author FROM books 
                                WHERE title LIKE ? OR author LIKE ? 
                                ORDER BY title LIMIT 10");
        $stmt->execute(["%$query%", "%$query%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode($results);

} catch(PDOException $e) {
    echo json_encode([]);
}