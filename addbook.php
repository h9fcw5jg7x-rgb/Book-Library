<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$dbname = "db2579122";
$username = "2579122";
$password = "Aminasalihu123";

$message = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $title = trim($_POST['title'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $year = (int)($_POST['year'] ?? 0);

        if ($title && $author && $genre && $year) {
            $stmt = $conn->prepare("INSERT INTO books (title, author, genre, year) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $author, $genre, $year]);
            header("Location: index.php");
            exit;
        } else {
            $message = "❌ Please fill in all fields!";
        }
    }

} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add New Book — Book Library</title>
    <link rel="stylesheet" href="css.css">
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
            padding: 40px 20px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: white;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .back-link {
            text-align: center;
            margin-bottom: 30px;
        }
        .back-link a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s;
        }
        .back-link a:hover {
            background: rgba(255,255,255,0.3);
        }
        .form-card {
            background: white;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .message {
            text-align: center;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff3cd;
            color: #856404;
        }
        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 20px;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Add New Book</h1>
        <div class="back-link">
            <a href="index.php">← Back to Library</a>
        </div>

        <div class="form-card">
            <?php if ($message): ?>
                <div class="message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="post" action="addbook.php">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" placeholder="Enter book title..." required>

                <label for="author">Author *</label>
                <input type="text" id="author" name="author" placeholder="Author name..." required>

                <label for="genre">Genre *</label>
                <select id="genre" name="genre" required>
                    <option value="">-- Select Genre --</option>
                    <option>Fiction</option>
                    <option>Non-Fiction</option>
                    <option>Science Fiction</option>
                    <option>Fantasy</option>
                    <option>Mystery</option>
                    <option>Education</option>
                    <option>History</option>
                    <option>Biography</option>
                </select>

                <label for="year">Year *</label>
                <input type="number" id="year" name="year" min="1000" max="2100" placeholder="e.g. 2024" required>

                <button type="submit">➕ Add Book</button>
            </form>
        </div>
    </div>
</body>
</html>