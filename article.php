<?php
require_once "db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare(
    "SELECT articles.*, categories.name AS category_name
     FROM articles
     LEFT JOIN categories ON articles.category_id = categories.id
     WHERE articles.id = ?"
);
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Article</title>
</head>
<body>
    <h1>NewsNow</h1>
    <p><a href="index.php">Home</a> | <a href="category.php">Categories</a></p>
    <hr>

    <?php if ($article): ?>
        <h2><?php echo htmlspecialchars($article["title"]); ?></h2>
        <p>Category: <?php echo htmlspecialchars($article["category_name"] ?? "General"); ?></p>
        <p>Author: <?php echo htmlspecialchars($article["author"]); ?></p>
        <p>Date: <?php echo htmlspecialchars($article["created_at"]); ?></p>
        <?php if (!empty($article["image"])): ?>
            <img src="<?php echo htmlspecialchars($article["image"]); ?>" width="350" alt="Article image">
        <?php endif; ?>
        <p><?php echo nl2br(htmlspecialchars($article["content"])); ?></p>
    <?php else: ?>
        <h2>Article Not Found</h2>
        <p>The article you are looking for does not exist.</p>
    <?php endif; ?>
</body>
</html>