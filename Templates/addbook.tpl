<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Book — Book Library</title>
</head>
<body>
    <h1>📖 Add New Book</h1>

    {if $message}
        <p><strong>{$message}</strong></p>
    {/if}

    <form method="post" action="addbook.php">
        <p>
            <label>Title:</label><br>
            <input type="text" name="title" required>
        </p>
        <p>
            <label>Author:</label><br>
            <input type="text" name="author" required>
        </p>
        <p>
            <label>Genre:</label><br>
            <input type="text" name="genre" required>
        </p>
        <p>
            <label>Year:</label><br>
            <input type="number" name="year" min="1000" max="2100" required>
        </p>
        <p>
            <button type="submit">➕ Add Book</button>
        </p>
    </form>

    <p><a href="index.php">← Back to Library</a></p>
</body>
</html>