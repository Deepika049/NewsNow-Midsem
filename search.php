<?php
require_once "db.php";

$search = trim($_GET["q"] ?? "");
$articles = [];

if ($search != "") {
    $stmt = $pdo->prepare(
        "SELECT * FROM articles
         WHERE title LIKE ? OR content LIKE ? OR author LIKE ?
         ORDER BY created_at DESC"
    );
    $word = "%" . $search . "%";
    $stmt->execute([$word, $word, $word]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Search</title>
</head>
<body>
    <h1>NewsNow</h1>
    <p><a href="index.php">Home</a> | <a href="category.php">Categories</a></p>
    <hr>

    <h2>Search News</h2>
    <form method="GET" action="search.php">
        <label>Enter a keyword:</label>
        <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($search != ""): ?>
        <h3>Search Results</h3>
        <?php if (count($articles) > 0): ?>
            <?php foreach ($articles as $article): ?>
                <h3><?php echo htmlspecialchars($article["title"]); ?></h3>
                <p><?php echo htmlspecialchars(substr($article["content"], 0, 150)); ?>...</p>
                <a href="article.php?id=<?php echo $article["id"]; ?>">Read More</a>
                <hr>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No articles found.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>