<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Book — Book Library</title>
</head>
<body>
    <h1>✏️ Edit Book</h1>

    {if $message}
        <p><strong>{$message}</strong></p>
    {/if}

    <form method="post" action="editbook.php?id={$book.id}">
        <p>
            <label>Title:</label><br>
            <input type="text" name="title" value="{$book.title|escape}" required>
        </p>
        <p>
            <label>Author:</label><br>
            <input type="text" name="author" value="{$book.author|escape}" required>
        </p>
        <p>
            <label>Genre:</label><br>
            <input type="text" name="genre" value="{$book.genre|escape}" required>
        </p>
        <p>
            <label>Year:</label><br>
            <input type="number" name="year" value="{$book.year}" min="1000" max="2100" required>
        </p>
        <p>
            <button type="submit">💾 Save Changes</button>
        </p>
    </form>

    <p><a href="index.php">← Back to Library</a></p>
</body>
</html>