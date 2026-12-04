<?php
if (!isset($conn)) {
    require __DIR__ . '/../config/db.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Library</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            color: #333;
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 20px;
            line-height: 1.6;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
        }

        nav {
            text-align: center;
            margin-bottom: 40px;
        }

        nav a {
            display: inline-block;
            margin: 0 8px;
            padding: 8px 16px;
            background: #3498db;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }

        nav a:hover {
            background: #2980b9;
        }

        .book-card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        .book-title {
            font-size: 1.25rem;
            color: #2980b9;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .book-author {
            color: #7f8c8d;
            font-style: italic;
            margin-bottom: 10px;
        }

        .book-genre {
            display: inline-block;
            background: #eaf2f8;
            color: #2980b9;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }

        .book-year {
            color: #e67e22;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .book-desc {
            color: #555;
            font-size: 0.95rem;
        }

        .form-wrapper {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            max-width: 500px;
            margin: 0 auto 40px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #2c3e50;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
        }

        button, .btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background 0.2s;
        }

        button:hover, .btn:hover {
            background: #2980b9;
        }

        .btn-edit {
            background: #f39c12;
            padding: 6px 12px;
            font-size: 0.9rem;
            width: auto;
            margin-right: 8px;
        }

        .btn-edit:hover {
            background: #e67e22;
        }

        .btn-delete {
            background: #e74c3c;
            padding: 6px 12px;
            font-size: 0.9rem;
            width: auto;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        h2 {
            color: #2c3e50;
            margin: 30px 0 15px;
        }
    </style>
</head>
<body>
    <h1>📚 Book Library</h1>
    
    <nav>
        <a href="index.php">Home</a>
        <a href="search.php">Search</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="add.php">Add Book</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>