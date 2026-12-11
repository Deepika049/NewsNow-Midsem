<?php
require_once "db.php";

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Categories</title>
</head>
<body>
    <h1>NewsNow</h1>
    <p><a href="index.php">Home</a> | <a href="search.php">Search</a></p>
    <hr>

    <h2>News Categories</h2>
    <?php foreach ($categories as $category): ?>
        <p>
            <a href="category.php?id=<?php echo $category["id"]; ?>">
                <?php echo htmlspecialchars($category["name"]); ?>
            </a>
        </p>
    <?php endforeach; ?>

    <?php
    if (isset($_GET["id"])) {
        $id = (int)$_GET["id"];
        $stmt = $pdo->prepare(
            "SELECT articles.*, categories.name AS category_name
             FROM articles
             LEFT JOIN categories ON articles.category_id = categories.id
             WHERE articles.category_id = ?
             ORDER BY articles.created_at DESC"
        );
        $stmt->execute([$id]);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
        <hr>
        <h2>Articles in this Category</h2>
        <?php if (count($articles) > 0): ?>
            <?php foreach ($articles as $article): ?>
                <h3><?php echo htmlspecialchars($article["title"]); ?></h3>
                <p><?php echo htmlspecialchars(substr($article["content"], 0, 150)); ?>...</p>
                <a href="article.php?id=<?php echo $article["id"]; ?>">Read More</a>
                <hr>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No articles found in this category.</p>
        <?php endif; ?>
    <?php } ?>
</body>
</html>