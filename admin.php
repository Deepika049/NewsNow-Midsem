<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

$stmt = $pdo->query(
    "SELECT articles.id, articles.title, categories.name AS category_name
     FROM articles
     LEFT JOIN categories ON articles.category_id = categories.id
     ORDER BY articles.id DESC"
);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Admin</title>
</head>
<body>
    <h1>NewsNow Admin</h1>
    <p><a href="index.php">Home</a> | <a href="logout.php">Logout</a></p>
    <hr>

    <h2>Manage Articles</h2>
    <p><a href="add-edit.php">Add New Article</a></p>

    <?php if (count($articles) > 0): ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?php echo $article["id"]; ?></td>
                    <td><?php echo htmlspecialchars($article["title"]); ?></td>
                    <td><?php echo htmlspecialchars($article["category_name"] ?? "General"); ?></td>
                    <td>
                        <a href="add-edit.php?id=<?php echo $article["id"]; ?>">Edit</a> |
                        <a href="admin.php?delete=<?php echo $article["id"]; ?>"
                           onclick="return confirm('Delete this article?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No articles available.</p>
    <?php endif; ?>
</body>
</html>