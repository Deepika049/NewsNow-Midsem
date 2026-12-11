<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

$message = "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$title = "";
$category_id = "";
$content = "";
$author = $_SESSION["fullname"];
$image = "";

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$article) {
        die("Article not found.");
    }

    $title = $article["title"];
    $category_id = $article["category_id"];
    $content = $article["content"];
    $author = $article["author"];
    $image = $article["image"];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $content = trim($_POST["content"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $image = $_POST["old_image"] ?? "";

    if ($title == "" || $category_id <= 0 || $content == "" || $author == "") {
        $message = "Please fill all the fields.";
    } else {
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
            $extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $allowed = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($extension, $allowed)) {
                $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
            } elseif ($_FILES["image"]["size"] > 2 * 1024 * 1024) {
                $message = "Image size must be less than 2 MB.";
            } else {
                if (!is_dir("uploads")) {
                    mkdir("uploads");
                }

                $filename = uniqid() . "." . $extension;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $filename)) {
                    $image = "uploads/" . $filename;
                } else {
                    $message = "Image could not be uploaded.";
                }
            }
        }

        if ($message == "") {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE articles
                     SET title = ?, category_id = ?, author = ?, content = ?, image = ?
                     WHERE id = ?"
                );
                $stmt->execute([$title, $category_id, $author, $content, $image, $id]);
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO articles (title, category_id, author, content, image)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([$title, $category_id, $author, $content, $image]);
            }

            header("Location: admin.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsNow - Add or Edit Article</title>
</head>
<body>
    <h1>NewsNow</h1>
    <p><a href="admin.php">Back to Admin</a></p>
    <hr>

    <h2><?php echo $id > 0 ? "Edit Article" : "Add Article"; ?></h2>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <p>
            <label>Article Title:</label><br>
            <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
        </p>

        <p>
            <label>Category:</label><br>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category["id"]; ?>"
                        <?php if ($category_id == $category["id"]) echo "selected"; ?>>
                        <?php echo htmlspecialchars($category["name"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Author:</label><br>
            <input type="text" name="author" value="<?php echo htmlspecialchars($author); ?>" required>
        </p>

        <p>
            <label>Article Image:</label><br>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        </p>

        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($image); ?>">

        <p>
            <label>Article Content:</label><br>
            <textarea name="content" rows="10" cols="60" required><?php echo htmlspecialchars($content); ?></textarea>
        </p>

        <button type="submit">Save Article</button>
    </form>
</body>
</html>