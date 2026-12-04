<?php
session_start();

$host = "localhost";
$dbname = "db2579122";
$username = "2579122";
$password = "Aminasalihu123";

require_once 'Smarty/Smarty.class.php';
$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__ . '/Templates/');
$smarty->setCompileDir(__DIR__ . '/templates_c/');
$smarty->setCacheDir(__DIR__ . '/cache/');
$smarty->setConfigDir(__DIR__ . '/configs/');

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $where = [];
    $params = [];

    $title = trim($_GET['title'] ?? '');
    $author = trim($_GET['author'] ?? '');
    $genre = trim($_GET['genre'] ?? '');
    $year = trim($_GET['year'] ?? '');

    if ($title) {
        $where[] = "title LIKE ?";
        $params[] = "%$title%";
    }
    if ($author) {
        $where[] = "author LIKE ?";
        $params[] = "%$author%";
    }
    if ($genre) {
        $where[] = "genre LIKE ?";
        $params[] = "%$genre%";
    }
    if ($year) {
        $where[] = "year = ?";
        $params[] = $year;
    }

    $sql = "SELECT * FROM books";
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY title";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $smarty->assign('books', $books);
    $smarty->assign('title_query', $title);
    $smarty->assign('author_query', $author);
    $smarty->assign('genre_query', $genre);
    $smarty->assign('year_query', $year);
    $smarty->display('search.tpl');

} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}