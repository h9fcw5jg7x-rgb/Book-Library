<?php
require_once 'security_headers.php';
ini_set("session.cookie_httponly", 1);
session_start();

$host = "localhost";
$dbname = "db2579122";
$username = "2579122";
$password = "Aminasalihu123";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->query("SELECT * FROM books ORDER BY title");
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>📚 Book Library</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .top-bar {
            text-align: right;
            margin-bottom: 20px;
        }
        .top-bar a, .top-bar span {
            color: white;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            margin-left: 10px;
        }
        .top-bar a:hover {
            background: rgba(255,255,255,0.3);
        }
        h1 {
            text-align: center;
            color: white;
            font-size: 2.2rem;
            margin-bottom: 25px;
        }
        .nav-links {
            text-align: center;
            margin-bottom: 25px;
        }
        .nav-links a {
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            margin: 0 8px;
            transition: all 0.3s;
        }
        .nav-links a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .search-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        .search-box input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            margin-top: 8px;
        }
        #ajax-results {
            list-style: none;
            margin-top: 10px;
        }
        #ajax-results li {
            padding: 10px 12px;
            cursor: pointer;
            border-radius: 6px;
        }
        #ajax-results li:hover {
            background: #f0f0f0;
        }
        .book-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .book-card:hover {
            transform: translateY(-3px);
        }
        .book-card h3 {
            color: #333;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }
        .book-meta {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }
        .book-actions a {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 5px;
            font-size: 0.9rem;
            margin-right: 8px;
        }
        .edit-btn {
            background: #e3f2fd;
            color: #1976d2;
        }
        .delete-btn {
            background: #ffebee;
            color: #c62828;
        }
        .no-books {
            text-align: center;
            color: white;
            font-size: 1.1rem;
            padding: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        hr {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.3);
            margin: 25px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>!</span>
                <a href="logout.php">🚪 Logout</a>
            <?php else: ?>
                <a href="login.php">🔐 Login</a>
            <?php endif; ?>
        </div>

        <h1>📚 Book Library</h1>

        <div class="nav-links">
            <a href="addbook.php">➕ Add New Book</a>
            <a href="search.php">🔍 Advanced Search</a>
        </div>

        <div class="search-box">
            <strong>⚡ Quick Search</strong>
            <input type="text" id="live-search" placeholder="Type a title or author...">
            <ul id="ajax-results"></ul>
        </div>

        <hr>

        <?php if (empty($books)): ?>
            <p class="no-books">📖 No books in the library yet. Be the first to add one!</p>
        <?php else: ?>
            <?php foreach ($books as $book): ?>
                <div class="book-card">
                    <h3><?= htmlspecialchars($book['title']) ?></h3>
                    <p class="book-meta">
                        by <?= htmlspecialchars($book['author']) ?> &nbsp;|&nbsp; 
                        <?= htmlspecialchars($book['genre']) ?> &nbsp;|&nbsp; 
                        <?= $book['year'] ?>
                    </p>
                    <p class="book-actions">
                        <a href="editbook.php?id=<?= $book['id'] ?>" class="edit-btn">✏️ Edit</a>
                        <a href="deletebook.php?id=<?= $book['id'] ?>" class="delete-btn">🗑️ Delete</a>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<script>
const searchInput = document.getElementById('live-search');
const resultsList = document.getElementById('ajax-results');
let timer;

searchInput.addEventListener('input', function() {
    clearTimeout(timer);
    const query = this.value.trim();
    
    timer = setTimeout(() => {
        if (query.length === 0) {
            resultsList.innerHTML = '';
            return;
        }

        fetch('search_ajax.php?q=' + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {
                resultsList.innerHTML = '';
                if (data.length === 0) {
                    resultsList.innerHTML = '<li style="color:#888;">No matches found</li>';
                    return;
                }
                data.forEach(book => {
                    const li = document.createElement('li');
                    li.textContent = `${book.title} — ${book.author}`;
                    li.style.padding = '10px 12px';
                    li.style.cursor = 'pointer';
                    li.onmouseover = () => li.style.background = '#f0f0f0';
                    li.onmouseout = () => li.style.background = '';
                    li.onclick = () => window.location.href = `editbook.php?id=${book.id}`;
                    resultsList.appendChild(li);
                });
            });
    }, 300);
});
</script>
</body>
</html>