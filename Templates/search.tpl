<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔍 Search Books — Book Library</title>
</head>
<body>
    <h1>🔍 Search Books</h1>

    <form method="get" action="search.php">
        <p>
            <label>Title:</label><br>
            <input type="text" name="title" value="{$title_query|escape}" placeholder="Search by title...">
        </p>
        <p>
            <label>Author:</label><br>
            <input type="text" name="author" value="{$author_query|escape}" placeholder="Search by author...">
        </p>
        <p>
            <label>Genre:</label><br>
            <input type="text" name="genre" value="{$genre_query|escape}" placeholder="e.g. Fantasy, Sci-Fi">
        </p>
        <p>
            <label>Year:</label><br>
            <input type="number" name="year" value="{$year_query}" placeholder="e.g. 2023">
        </p>
        <p>
            <button type="submit">🔍 Search</button>
            <a href="search.php">Clear</a>
        </p>
    </form>

    <hr>

    {if !$books}
        <p>No books found matching your search.</p>
    {else}
        <p><strong>{$books|count}</strong> book(s) found:</p>
        {foreach from=$books item=book}
            <div>
                <h3>{$book.title|escape}</h3>
                <p>by {$book.author|escape} | {$book.genre|escape} | {$book.year}</p>
                <p>
                    <a href="editbook.php?id={$book.id}">✏️ Edit</a>
                    |
                    <a href="deletebook.php?id={$book.id}">🗑️ Delete</a>
                </p>
            </div>
        {/foreach}
    {/if}

    <p><a href="index.php">← Back to Library</a></p>
</body>
</html>