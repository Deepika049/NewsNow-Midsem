<?php
session_start();
require_once "db.php";

$sql = "SELECT articles.*, categories.name AS category_name
        FROM articles
        LEFT JOIN categories ON articles.category_id = categories.id
        ORDER BY articles.created_at DESC";
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Home</title>
</head>
<body>
    <h1>NewsNow</h1>

    <p>
        <a href="index.php">Home</a> |
        <a href="category.php">Categories</a> |
        <a href="search.php">Search</a> |
        <?php if (isset($_SESSION["user_id"])): ?>
            Welcome, <?php echo htmlspecialchars($_SESSION["fullname"]); ?> |
            <a href="logout.php">Logout</a>
            <?php if ($_SESSION["role"] == "admin"): ?>
                | <a href="admin.php">Admin</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php">Login</a> |
            <a href="register.php">Register</a>
        <?php endif; ?>
    </p>

    <hr>
    <h2>Latest News</h2>

    <?php if (count($articles) > 0): ?>
        <?php foreach ($articles as $article): ?>
            <h3><?php echo htmlspecialchars($article["title"]); ?></h3>
            <p>Category: <?php echo htmlspecialchars($article["category_name"] ?? "General"); ?></p>
            <p>Author: <?php echo htmlspecialchars($article["author"]); ?></p>
            <?php if (!empty($article["image"])): ?>
                <img src="<?php echo htmlspecialchars($article["image"]); ?>" width="250" alt="Article image">
            <?php endif; ?>
            <p><?php echo htmlspecialchars(substr($article["content"], 0, 180)); ?>...</p>
            <a href="article.php?id=<?php echo $article["id"]; ?>">Read More</a>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No news articles are available.</p>
    <?php endif; ?>

    <p>Copyright 2026 NewsNow</p>
</body>
</html>