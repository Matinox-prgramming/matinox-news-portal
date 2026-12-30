<?php
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title !== "" && $category !== "" && $content !== "") {
        $stmt = $pdo->prepare(
            "INSERT INTO news (title, category, content)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$title, $category, $content]);

        header("Location: admin.php");
        exit;
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add News</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header><h1>Add New Article</h1></header>

<main class="card">
    <p><?= htmlspecialchars($error) ?></p>

    <form method="POST">
        <input name="title" placeholder="News Title" required>
        <input name="category" placeholder="Category" required>
        <textarea name="content" placeholder="News Content"
                  required></textarea>
        <button type="submit">Publish News</button>
    </form>
</main>

</body>
</html>